<script setup>
import AppNavigation from './components/AppNavigation.vue'
import { useAuth } from './composables/useAuth.js'

const { authLoading } = useAuth()
</script>


<template>
  <AppNavigation />

  <main class="main-content">
    <div v-if="authLoading" class="loading-message">
      Loading...
    </div>

    <RouterView v-else />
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
  font-size: 40px;
  color: #6b7280;
}
</style>
