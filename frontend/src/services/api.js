// Send requests to the PHP API and handle shared network and session errors.

// Keep a callback for expired sessions and a version number for the current login.
let unauthorizedHandler = null
let authVersion = 0

// Allow the authentication module to register its session expiration handler.
export function setUnauthorizedHandler(handler) {
  unauthorizedHandler = handler
}

// Mark requests from the previous login as outdated.
export function advanceAuthVersion() {
  authVersion++
}

// Send a request and return the JSON response, or throw a readable error.
export async function apiRequest(endpoint, method = 'GET', body = null) {
  // Remember which login was active when this request started.
  const requestVersion = authVersion
  const options = {
    method,
    credentials: 'same-origin',
    headers: { Accept: 'application/json' }
  }
  // Convert submitted form data into JSON for PHP.
  if (body !== null) {
    options.headers['Content-Type'] = 'application/json'
    options.body = JSON.stringify(body)
  }

  // Get a security token before sending a POST request.
  if (method.toUpperCase() === 'POST') {
    const tokenData = await apiRequest('auth/csrf.php')
    // Do not send the POST if the user changed while fetching the token.
    if (requestVersion !== authVersion) {
      throw new Error('Your session changed. Please try again.')
    }
    options.headers['X-CSRF-Token'] = tokenData.csrf_token
  }

  // Send the request to the same website so the session cookie is included.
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

  // Read the JSON response and handle invalid server responses.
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
  // Keep the HTTP status so callers can distinguish different errors.
  if (!response.ok) {
    const error = new Error(data?.error || 'Request failed. Please try again.')
    error.status = response.status
    throw error
  }
  return data
}
