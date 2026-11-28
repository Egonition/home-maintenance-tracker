// Share maintenance tasks and history between pages and save changes through the PHP API.

import { computed, ref, watch } from 'vue'
import { apiRequest } from '../services/api.js'
import { useAuth } from './useAuth.js'

const { user } = useAuth()

// Store records for the current user in shared reactive lists.
const tasks = ref([])
const history = ref([])

// Track loading, saving and errors so pages can display the correct state.
const loading = ref(false)
const saving = ref(false)
const error = ref('')

// Use version numbers to ignore old requests after an account change or a newer load.
let accountVersion = 0
let loadVersion = 0

// Clear data whenever the authenticated account changes
watch(
  () => user.value?.user_id ?? null,
  () => {
    accountVersion++
    loadVersion++

    tasks.value = []
    history.value = []

    loading.value = false
    saving.value = false
    error.value = ''
  },
  // Clear records immediately when the user changes.
  { flush: 'sync' }
)

// Convert PHP task properties into Vue properties
function mapTask(task) {
  return {
    id: String(task.task_id),
    name: task.task_name,
    categoryId: Number(task.category_id),
    category: task.category_name,
    description: task.description ?? '',
    dueDate: task.due_date,
    status: task.status,
    isRecurring: Boolean(task.is_recurring),
    recurrenceInterval: task.recurrence_interval,
    recurrenceUnit: task.recurrence_unit,
    isArchived: Boolean(task.is_archived),
    createdAt: task.created_at
  }
}

// Convert PHP history properties into Vue properties
function mapHistory(record) {
  return {
    id: String(record.history_id),
    taskId: String(record.task_id),
    taskName: record.task_name,
    category: record.category_name,
    completedDate: record.completed_date,
    cost: Number(record.cost ?? 0),
    notes: record.notes ?? ''
  }
}

// Convert Vue task properties into PHP properties
function buildTaskPayload(task) {
  return {
    task_name: task.name,
    category_id: Number(task.categoryId),
    description: task.description ?? '',
    due_date: task.dueDate,
    is_recurring: Boolean(task.isRecurring),

    recurrence_interval: task.isRecurring
      ? Number(task.recurrenceInterval)
      : null,

    recurrence_unit: task.isRecurring
      ? task.recurrenceUnit
      : null
  }
}

// Load tasks and history together for the logged-in user.
async function loadData() {
  if (!user.value) {
    return false
  }

  // Remember the current account and mark this as the newest load.
  const currentAccount = accountVersion
  const currentLoad = ++loadVersion

  loading.value = true
  error.value = ''

  try {
    // Request both lists at the same time to reduce waiting.
    const [taskData, historyData] = await Promise.all([
      apiRequest('tasks/list.php'),
      apiRequest('history/list.php')
    ])

    // Ignore responses from previous accounts
    // or outdated requests
    if (
      currentAccount !== accountVersion ||
      currentLoad !== loadVersion
    ) {
      return false
    }

    // Check that both responses contain lists before using them.
    if (
      !Array.isArray(taskData) ||
      !Array.isArray(historyData)
    ) {
      throw new Error('Invalid maintenance data.')
    }

    // Convert the returned database records into the format used by Vue.
    tasks.value = taskData.map(mapTask)
    history.value = historyData.map(mapHistory)

    return true

  } catch (err) {
    if (
      currentAccount === accountVersion &&
      currentLoad === loadVersion
    ) {
      error.value = err.message

      if (err.status === 401) {
        tasks.value = []
        history.value = []
      }
    }

    return false

  } finally {
    if (
      currentAccount === accountVersion &&
      currentLoad === loadVersion
    ) {
      loading.value = false
    }
  }
}

// Use one shared function for all maintenance changes.
async function saveRequest(endpoint, payload) {
  // Prevent saving while logged out or while another save is running.
  if (!user.value || saving.value) {
    return false
  }

  const currentAccount = accountVersion

  saving.value = true
  error.value = ''

  try {
    await apiRequest(endpoint, 'POST', payload)

    if (currentAccount !== accountVersion) {
      return false
    }

    // Refresh data after a successful database change
    await loadData()

    // The database change succeeded; a refresh error is reported separately.
    return currentAccount === accountVersion

  } catch (err) {
    if (currentAccount === accountVersion) {
      error.value = err.message

      if (err.status === 401) {
        tasks.value = []
        history.value = []
      }
    }

    return false

  } finally {
    if (currentAccount === accountVersion) {
      saving.value = false
    }
  }
}

// Create a new maintenance task.
async function addTask(task) {
  return await saveRequest(
    'tasks/create.php',
    buildTaskPayload(task)
  )
}

// Send the task ID and edited details to update an existing task.
async function updateTask(taskId, task) {
  return await saveRequest(
    'tasks/update.php',
    {
      task_id: Number(taskId),
      ...buildTaskPayload(task)
    }
  )
}

// Hide a task without deleting its history.
async function archiveTask(taskId) {
  return await saveRequest(
    'tasks/archive.php',
    {
      task_id: Number(taskId)
    }
  )
}

// Return an archived task to its previous status.
async function restoreTask(taskId) {
  return await saveRequest(
    'tasks/restore.php',
    {
      task_id: Number(taskId)
    }
  )
}

// Permanently delete a task and its associated history.
async function deleteTask(taskId) {
  return await saveRequest(
    'tasks/delete.php',
    {
      task_id: Number(taskId)
    }
  )
}

// Permanently delete an individual maintenance history record.
async function deleteHistory(historyId) {
  return await saveRequest(
    'history/delete.php',
    {
      history_id: Number(historyId)
    }
  )
}

// Permanently clear all maintenance history for the current user.
async function clearHistory() {
  return await saveRequest(
    'history/clear.php',
    {
      confirm: true
    }
  )
}

// Record completion details; use zero when no cost is entered.
async function completeTask(taskId, completion) {
  return await saveRequest(
    'tasks/complete.php',
    {
      task_id: Number(taskId),
      completed_date: completion.completedDate,
      cost: completion.cost === ''
        ? 0
        : completion.cost ?? 0,
      notes: completion.notes ?? ''
    }
  )
}

// Provide shared records, filtered lists and actions to the Vue pages.
export function useMaintenanceApi() {
  // Show pending tasks that have not been archived.
  const activeTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'pending' &&
      !task.isArchived
    )
  )

  // Separate completed tasks from active and archived tasks.
  const completedTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'completed' &&
      !task.isArchived
    )
  )

  // Include archived tasks regardless of their completion status.
  const archivedTasks = computed(() =>
    tasks.value.filter(task => task.isArchived)
  )

  return {
    tasks,
    history,
    activeTasks,
    completedTasks,
    archivedTasks,
    loading,
    saving,
    error,
    loadData,
    addTask,
    updateTask,
    archiveTask,
    restoreTask,
    deleteTask,
    completeTask,
    deleteHistory,
    clearHistory
  }
}