<script setup>
// Provide page links, a mobile menu and logout.
import { ref, watch } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const router = useRouter()

const {
  user,
  isAuthenticated,
  authLoading,
  logout
} = useAuth()

// Track logout progress and whether the mobile menu is open.
const loggingOut = ref(false)
const menuOpen = ref(false)
// Close the mobile menu when the current page changes.
watch(() => router.currentRoute.value.fullPath, () => { menuOpen.value = false })


// End the session and return to login; show an alert if logout fails.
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
      <!-- The brand links to the dashboard or login depending on session state. -->
      <RouterLink
        :to="isAuthenticated ? '/dashboard' : '/login'"
        class="brand"
        @click="menuOpen = false"
      >
        Home Maintenance Tracker
      </RouterLink>

      <!-- Toggle the mobile menu and tell assistive technology whether it is open. -->
      <button v-if="!authLoading" type="button" class="menu-toggle"
        :aria-expanded="menuOpen" aria-controls="main-navigation"
        @click="menuOpen = !menuOpen">
        {{ menuOpen ? 'Close' : 'Menu' }}
      </button>
      <nav v-if="!authLoading" id="main-navigation" class="nav-links"
        :class="{ 'menu-open': menuOpen }" aria-label="Main navigation"
        @keydown.esc="menuOpen = false" @click="($event.target.closest('a')) && (menuOpen = false)">
        <!-- Show maintenance links only to logged-in users. -->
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

          <!-- Display the current user and provide a logout button. -->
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
/* Set the navigation bar background and border. */
.navigation {
  background: var(--primary);
  color: white;
}

/* Arrange the brand, page links and account controls. */
.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 16px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
}

/* Style the application name. */
.brand {
  color: white;
  font-size: 18px;
  font-weight: bold;
  text-decoration: none;
}

/* Arrange the navigation links. */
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

/* Group the user name and logout button. */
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

/* Adjust the layout for smaller screens. */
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

/* Hide the mobile menu button on larger screens. */
.menu-toggle { display: none; }
.brand, .user-name { overflow-wrap: anywhere; min-width: 0; }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) {
  .nav-container { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; padding: 12px; gap: 12px; }
  .brand { font-size: 16px; }
  .menu-toggle { display: block; min-height: 44px; padding: 8px 12px; border: 1px solid #94a3b8; border-radius: 8px; background: #334155; color: white; }
  .nav-links { display: none; grid-column: 1 / -1; min-width: 0; }
  .nav-links.menu-open { display: flex; flex-direction: column; align-items: stretch; }
  .nav-links a, .logout-button { min-height: 44px; display: flex; align-items: center; }
  .account-section { flex-wrap: wrap; justify-content: space-between; padding: 12px 0 0; border-top: 1px solid #64748b; }
}
</style>