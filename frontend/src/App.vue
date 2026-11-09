
<script setup>
import { RouterView } from 'vue-router'
import AppNavigation from './components/AppNavigation.vue'
</script>

<template>
  <AppNavigation />

  <main class="main-content">
    <RouterView />
  </main>
</template>

<style scoped>
.main-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 32px 24px;
}
</style>
