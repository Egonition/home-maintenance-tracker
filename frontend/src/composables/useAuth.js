import { computed, ref } from 'vue'

const user = ref(null)
const authLoading = ref(true)

async function apiRequest(endpoint, method = 'GET', body = null) {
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

  const response = await fetch(`/api/auth/${endpoint}`, options)
  const data = await response.json()

  if (!response.ok) {
    const error = new Error(data.error || 'Request failed.')
    error.status = response.status
    throw error
  }

  return data
}

export function useAuth() {
  const isAuthenticated = computed(() => user.value !== null)

  async function register(formData) {
    return await apiRequest('register.php', 'POST', formData)
  }

  async function login(email, password) {
    const data = await apiRequest('login.php', 'POST', {
      email,
      password
    })

    user.value = data.user

    return data
  }

  async function logout() {
    await apiRequest('logout.php', 'POST')
    user.value = null
  }

  async function checkSession() {
    authLoading.value = true

    try {
      const data = await apiRequest('session.php')

      user.value = data.authenticated ? data.user : null
    } catch (error) {
      user.value = null

      if (error.status !== 401) {
        console.error('Session check failed:', error)
      }
    } finally {
      authLoading.value = false
    }
  }

  return {
    user,
    authLoading,
    isAuthenticated,
    register,
    login,
    logout,
    checkSession
  }
}