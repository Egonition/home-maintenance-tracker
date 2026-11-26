// Define application pages and control navigation based on login status.

import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '../composables/useAuth.js'

import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import TaskView from '../views/TaskView.vue'
import HistoryView from '../views/HistoryView.vue'
import ArchivedView from '../views/ArchivedView.vue'

// Use normal browser URLs and the configured application base path.
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  // Match each URL to its Vue page and mark pages that require login.
  routes: [
    {
      path: '/',
      redirect: '/dashboard'
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: { guestOnly: true }
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
      meta: { requiresAuth: true }
    },
    {
      path: '/tasks/new',
      name: 'add-task',
      component: TaskView,
      meta: { requiresAuth: true }
    },
    {
      // Reuse the task form and pass the task ID through the URL.
      path: '/tasks/:id/edit',
      name: 'edit-task',
      component: TaskView,
      meta: { requiresAuth: true }
    },
    {
      path: '/history',
      name: 'history',
      component: HistoryView,
      meta: { requiresAuth: true }
    },
    {
      path: '/archived',
      name: 'archived',
      component: ArchivedView,
      meta: { requiresAuth: true }
    },
    {
      // Send unknown URLs back to the dashboard.
      path: '/:pathMatch(.*)*',
      redirect: '/dashboard'
    }
  ]
})

// Check login requirements before opening a page.
router.beforeEach(async (to) => {
  const {
    isAuthenticated,
    authLoading,
    authError,
    checkSession
  } = useAuth()

  // Verify the session when the application first loads
  if (authLoading.value) {
    await checkSession()
  }

  // Keep the requested route while the initial session check is unavailable.
  // App.vue hides protected content and offers a retry.
  if (authError.value) return true

  // Redirect unauthenticated users to login
  if (to.meta.requiresAuth && !isAuthenticated.value) {
    return { name: 'login' }
  }

  // Redirect authenticated users away from login
  if (to.meta.guestOnly && isAuthenticated.value) {
    return { name: 'dashboard' }
  }

  return true
})

export default router