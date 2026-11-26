<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const router = useRouter()

const {
  user,
  isAuthenticated,
  authLoading,
  logout
} = useAuth()

const loggingOut = ref(false)


async function handleLogout() {
  loggingOut.value = true

  try {
    await logout()
    await router.replace('/login')
  } catch (error) {
    window.alert('Unable to log out. Please try again.')
  } finally {
    loggingOut.value = false
  }
}
</script>

<template>
  <header class="navigation">
    <div class="nav-container">
      <RouterLink
        :to="isAuthenticated ? '/dashboard' : '/login'"
        class="brand"
      >
        Home Maintenance Tracker
      </RouterLink>

      <nav v-if="!authLoading" class="nav-links">
        <template v-if="isAuthenticated">
          <RouterLink to="/dashboard">
            Dashboard
          </RouterLink>

          <RouterLink to="/tasks/new">
            Add Task
          </RouterLink>

          <RouterLink to="/history">
            History
          </RouterLink>

          <RouterLink to="/archived">
            Archived
          </RouterLink>

          <div class="account-section">
            <span class="user-name">
              {{ user.first_name }} {{ user.last_name }}
            </span>

            <button
              class="logout-button"
              :disabled="loggingOut"
              @click="handleLogout"
            >
              {{ loggingOut ? 'Logging out...' : 'Logout' }}
            </button>
          </div>
        </template>

        <RouterLink v-else to="/login">
          Login
        </RouterLink>
      </nav>
    </div>
  </header>
</template>

<style scoped>
.navigation {
  background: var(--primary);
  color: white;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 16px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
}

.brand {
  color: white;
  font-size: 18px;
  font-weight: bold;
  text-decoration: none;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 20px;
  flex-wrap: wrap;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-size: 14px;
}

.nav-links a.router-link-active {
  font-weight: bold;
  text-decoration: underline;
  text-underline-offset: 6px;
}

.account-section {
  display: flex;
  align-items: center;
  gap: 12px;
  padding-left: 18px;
  border-left: 1px solid rgba(255, 255, 255, 0.3);
}

.user-name {
  font-size: 14px;
  font-weight: bold;
}

.logout-button {
  background: rgba(255, 255, 255, 0.15);
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.4);
  padding: 8px 12px;
  border-radius: 8px;
  cursor: pointer;
}

.logout-button:hover {
  background: rgba(255, 255, 255, 0.25);
}

.logout-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

@media (max-width: 900px) {
  .nav-container {
    flex-direction: column;
    align-items: flex-start;
  }

  .nav-links {
    gap: 14px;
  }

  .account-section {
    padding-left: 0;
    border-left: none;
  }
}

.navigation { background: #1e293b; border-bottom: 1px solid #334155; } .brand { font-weight: 700; letter-spacing: -.025em; } .nav-links { gap: 8px; } .nav-links a { color: #e2e8f0; padding: 9px 11px; border-radius: 7px; } .nav-links a:hover { background: #334155; } .nav-links a.router-link-active { background: #334155; color: #bfdbfe; text-decoration: none; } .user-name { color: #e2e8f0; }
</style>