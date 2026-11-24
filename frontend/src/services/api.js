export async function apiRequest(
  endpoint,
  method = 'GET',
  body = null
) {
  const options = {
    method,
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json'
    }
  }

  if (body !== null) {
    options.headers['Content-Type'] = 'application/json'
    options.body = JSON.stringify(body)
  }

  const response = await fetch(`/api/${endpoint}`, options)

  let data

  try {
    data = await response.json()
  } catch {
    const error = new Error(
      'The server returned an invalid response.'
    )

    error.status = response.status

    throw error
  }

  if (!response.ok) {
    const error = new Error(
      data.error || 'Request failed.'
    )

    error.status = response.status

    throw error
  }

  return data
}