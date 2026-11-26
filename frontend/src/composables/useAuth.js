// Share login information and session checks across all Vue pages.

import { computed, ref } from 'vue'
import { apiRequest, setUnauthorizedHandler, advanceAuthVersion } from '../services/api.js'

// Keep shared authentication state outside the composable so every page uses the same data.
const user = ref(null)
const authLoading = ref(true)
const authError = ref('')
const sessionMessage = ref('')
// Track the current session check and login version to avoid outdated results.
let sessionCheck = null
let version = 0

// Update the current user and invalidate requests from the previous login.
function setUser(nextUser) {
  version++
  advanceAuthVersion()
  user.value = nextUser
}

// Clear the logged-in user and show a message when the session expires.
function expireSession() {
  if (user.value) {
    sessionMessage.value = 'Your session has expired. Please log in again.'
    setUser(null)
  }
}
// Connect API session errors to the shared authentication state.
setUnauthorizedHandler(expireSession)

// Provide authentication state and actions to pages and navigation guards.
export function useAuth() {
  const isAuthenticated = computed(() => user.value !== null)

  // Send registration details to PHP without automatically logging in.
  async function register(formData) {
    return await apiRequest('auth/register.php', 'POST', formData)
  }

  // Log in through PHP and store the returned user information.
  async function login(email, password) {
    const data = await apiRequest('auth/login.php', 'POST', { email, password })
    sessionMessage.value = ''
    authError.value = ''
    setUser(data.user)
    return data
  }

  // End the server session before clearing the local user.
  async function logout() {
    try {
      await apiRequest('auth/logout.php', 'POST')
    } catch (error) {
      // An already expired session can still be cleared locally.
      if (error.status !== 401) throw error
    }
    sessionMessage.value = ''
    authError.value = ''
    setUser(null)
  }

  // Ask PHP whether the browser still has a valid login session.
  function checkSession() {
    // Reuse an existing check instead of sending duplicate requests.
    if (sessionCheck) return sessionCheck
    const currentVersion = version
    authLoading.value = true
    authError.value = ''
    sessionCheck = (async () => {
      try {
        const data = await apiRequest('auth/session.php')
        // Ignore the result if the login changed while waiting.
        if (currentVersion !== version) return false
        setUser(data.authenticated ? data.user : null)
        return true
      } catch (error) {
        if (currentVersion !== version) return false
        // Treat an unauthorized response as a missing or expired session.
        if (error.status === 401) {
          if (user.value) expireSession()
          else setUser(null)
          return true
        }
        // Keep connection errors separate from normal logged-out sessions.
        authError.value = error.message
        return false
      // Release the shared check so another attempt can be made.
      } finally {
        authLoading.value = false
        sessionCheck = null
      }
    })()
    return sessionCheck
  }

  return { user, authLoading, authError, sessionMessage, isAuthenticated, register, login, logout, checkSession }
}
