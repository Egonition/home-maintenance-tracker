<script setup>
import { watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import AppNavigation from './components/AppNavigation.vue'
import { useAuth } from './composables/useAuth.js'

const { authLoading, authError, sessionMessage, isAuthenticated, checkSession } = useAuth()
const router = useRouter()
const route = useRoute()

// Also handle authentication changes without a navigation request.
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
  <AppNavigation v-if="!authLoading && !authError" />

  <main class="main-content">
    <div v-if="authLoading" class="loading-message">
      Loading...
    </div>

    <div v-else-if="authError" class="session-notice" role="alert">
      <p>{{ authError }}</p>
      <button type="button" @click="checkSession">Retry</button>
    </div>

    <template v-else>
      <p v-if="sessionMessage && route.name === 'login'" class="session-notice" role="status">
        {{ sessionMessage }}
      </p>
      <RouterView v-if="!route.meta.requiresAuth || isAuthenticated" />
    </template>
  </main>
</template>

<style scoped>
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

@media (max-width: 1023px) { .main-content { padding: 24px 20px; } }
@media (max-width: 767px) { .main-content { padding: 20px 12px; } .session-notice button { min-height: 44px; } }
</style>
