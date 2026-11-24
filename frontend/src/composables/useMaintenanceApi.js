import { computed, ref, watch } from 'vue'
import { apiRequest } from '../services/api.js'
import { useAuth } from './useAuth.js'

const { user } = useAuth()

const tasks = ref([])
const history = ref([])

const loading = ref(false)
const saving = ref(false)
const error = ref('')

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

async function loadData() {
  if (!user.value) {
    return false
  }

  const currentAccount = accountVersion
  const currentLoad = ++loadVersion

  loading.value = true
  error.value = ''

  try {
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

    if (
      !Array.isArray(taskData) ||
      !Array.isArray(historyData)
    ) {
      throw new Error('Invalid maintenance data.')
    }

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

async function saveRequest(endpoint, payload) {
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

async function addTask(task) {
  return await saveRequest(
    'tasks/create.php',
    buildTaskPayload(task)
  )
}

async function updateTask(taskId, task) {
  return await saveRequest(
    'tasks/update.php',
    {
      task_id: Number(taskId),
      ...buildTaskPayload(task)
    }
  )
}

async function archiveTask(taskId) {
  return await saveRequest(
    'tasks/archive.php',
    {
      task_id: Number(taskId)
    }
  )
}

async function restoreTask(taskId) {
  return await saveRequest(
    'tasks/restore.php',
    {
      task_id: Number(taskId)
    }
  )
}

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

export function useMaintenanceApi() {
  const activeTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'pending' &&
      !task.isArchived
    )
  )

  const completedTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'completed' &&
      !task.isArchived
    )
  )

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
    completeTask
  }
}