import { computed, ref } from 'vue'
import { apiRequest, setUnauthorizedHandler, advanceAuthVersion } from '../services/api.js'

const user = ref(null)
const authLoading = ref(true)
const authError = ref('')
const sessionMessage = ref('')
let sessionCheck = null
let version = 0

function setUser(nextUser) {
  version++
  advanceAuthVersion()
  user.value = nextUser
}

function expireSession() {
  if (user.value) {
    sessionMessage.value = 'Your session has expired. Please log in again.'
    setUser(null)
  }
}
setUnauthorizedHandler(expireSession)

export function useAuth() {
  const isAuthenticated = computed(() => user.value !== null)

  async function register(formData) {
    return await apiRequest('auth/register.php', 'POST', formData)
  }

  async function login(email, password) {
    const data = await apiRequest('auth/login.php', 'POST', { email, password })
    sessionMessage.value = ''
    authError.value = ''
    setUser(data.user)
    return data
  }

  async function logout() {
    try {
      await apiRequest('auth/logout.php', 'POST')
    } catch (error) {
      if (error.status !== 401) throw error
    }
    sessionMessage.value = ''
    authError.value = ''
    setUser(null)
  }

  function checkSession() {
    if (sessionCheck) return sessionCheck
    const currentVersion = version
    authLoading.value = true
    authError.value = ''
    sessionCheck = (async () => {
      try {
        const data = await apiRequest('auth/session.php')
        if (currentVersion !== version) return false
        setUser(data.authenticated ? data.user : null)
        return true
      } catch (error) {
        if (currentVersion !== version) return false
        if (error.status === 401) {
          if (user.value) expireSession()
          else setUser(null)
          return true
        }
        authError.value = error.message
        return false
      } finally {
        authLoading.value = false
        sessionCheck = null
      }
    })()
    return sessionCheck
  }

  return { user, authLoading, authError, sessionMessage, isAuthenticated, register, login, logout, checkSession }
}
