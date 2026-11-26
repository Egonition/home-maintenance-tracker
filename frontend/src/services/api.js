let unauthorizedHandler = null
let authVersion = 0

export function setUnauthorizedHandler(handler) {
  unauthorizedHandler = handler
}

export function advanceAuthVersion() {
  authVersion++
}

export async function apiRequest(endpoint, method = 'GET', body = null) {
  const requestVersion = authVersion
  const options = {
    method,
    credentials: 'same-origin',
    headers: { Accept: 'application/json' }
  }
  if (body !== null) {
    options.headers['Content-Type'] = 'application/json'
    options.body = JSON.stringify(body)
  }

  if (method.toUpperCase() === 'POST') {
    const tokenData = await apiRequest('auth/csrf.php')
    if (requestVersion !== authVersion) {
      throw new Error('Your session changed. Please try again.')
    }
    options.headers['X-CSRF-Token'] = tokenData.csrf_token
  }

  let response
  try {
    response = await fetch(`/api/${endpoint}`, options)
  } catch {
    throw new Error('Unable to connect to the server. Please try again.')
  }

  // Login failures are not expired sessions. Ignore stale responses.
  if (response.status === 401 && !endpoint.startsWith('auth/') && requestVersion === authVersion) {
    unauthorizedHandler?.()
  }

  let data
  try {
    data = await response.json()
  } catch {
    const error = new Error(response.status >= 500
      ? 'The server is temporarily unavailable. Please try again.'
      : 'The server returned an invalid response.')
    error.status = response.status
    throw error
  }
  if (!response.ok) {
    const error = new Error(data?.error || 'Request failed. Please try again.')
    error.status = response.status
    throw error
  }
  return data
}
