<script setup>
// Control the main layout and keep protected pages hidden until the session is checked.
import { watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import AppNavigation from './components/AppNavigation.vue'
import { useAuth } from './composables/useAuth.js'

// Use the shared login state to decide which page can be shown.
const { authLoading, authError, sessionMessage, isAuthenticated, checkSession } = useAuth()
const router = useRouter()
const route = useRoute()

// Also handle authentication changes without a navigation request.
// Redirect when the session or current page changes.
watch([isAuthenticated, authLoading, authError, () => route.fullPath], () => {
  if (authLoading.value || authError.value) return
  if (route.meta.requiresAuth && !isAuthenticated.value) {
    router.replace({ name: 'login' })
  } else if (route.meta.guestOnly && isAuthenticated.value) {
    router.replace({ name: 'dashboard' })
  }
}, { immediate: true })
</script>


<template>
  <!-- Show navigation only after the session check succeeds. -->
  <AppNavigation v-if="!authLoading && !authError" />

  <main class="main-content">
    <!-- Wait for the session check before showing page content. -->
    <div v-if="authLoading" class="loading-message">
      Loading...
    </div>

    <!-- Allow the user to retry a failed session check. -->
    <div v-else-if="authError" class="session-notice" role="alert">
      <p>{{ authError }}</p>
      <button type="button" @click="checkSession">Retry</button>
    </div>

    <template v-else>
      <p v-if="sessionMessage && route.name === 'login'" class="session-notice" role="status">
        {{ sessionMessage }}
      </p>
      <!-- Show the current page only when access is allowed. -->
      <RouterView v-if="!route.meta.requiresAuth || isAuthenticated" />
    </template>
  </main>
</template>

<style scoped>
/* Set the maximum page width and spacing around the content. */
.main-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 32px 24px;
}
.loading-message {
  text-align: center;
  font-size: 16px;
  color: var(--muted);
}
/* Style session errors and retry notices. */
.session-notice {
  text-align: center;
  padding: 16px;
  margin-bottom: 16px;
  background: var(--surface-muted);
  color: var(--secondary-text);
  border-radius: 8px;
}
.session-notice button {
  margin-top: 12px;
  padding: 8px 16px;
  border: 0;
  border-radius: 8px;
  background: var(--primary);
  color: white;
  cursor: pointer;
}

.session-notice { border: 1px solid var(--border); background: var(--surface); box-shadow: var(--shadow); } .session-notice p { margin: 0; }

/* Adjust the layout for tablets and smaller screens. */
@media (max-width: 1023px) { .main-content { padding: 24px 20px; } }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) { .main-content { padding: 20px 12px; } .session-notice button { min-height: 44px; } }
</style>
