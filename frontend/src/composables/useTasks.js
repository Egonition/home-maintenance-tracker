import { computed, ref, watch } from 'vue'

const STORAGE_KEY = 'home-maintenance-tasks'
const HISTORY_KEY = 'home-maintenance-history'

function loadData(key) {
  try {
    const saved = localStorage.getItem(key)
    const parsed = saved ? JSON.parse(saved) : []
    return Array.isArray(parsed) ? parsed : []
  } catch {
    return []
  }
}

const tasks = ref(loadData(STORAGE_KEY))
const history = ref(loadData(HISTORY_KEY))

watch(
  tasks,
  updated => localStorage.setItem(STORAGE_KEY, JSON.stringify(updated)),
  { deep: true }
)

watch(
  history,
  updated => localStorage.setItem(HISTORY_KEY, JSON.stringify(updated)),
  { deep: true }
)

function nextDueDate(dateString, interval, unit) {
  const date = new Date(`${dateString}T12:00:00`)
  const amount = Number(interval)

  if (unit === 'days') {
    date.setDate(date.getDate() + amount)
  } else if (unit === 'weeks') {
    date.setDate(date.getDate() + amount * 7)
  } else if (unit === 'months' || unit === 'years') {
    const originalDay = date.getDate()

    if (unit === 'months') {
      date.setDate(1)
      date.setMonth(date.getMonth() + amount)
    } else {
      date.setDate(1)
      date.setFullYear(date.getFullYear() + amount)
    }

    const lastDay = new Date(
      date.getFullYear(),
      date.getMonth() + 1,
      0
    ).getDate()

    date.setDate(Math.min(originalDay, lastDay))
  }

  return [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0')
  ].join('-')
}

export function useTasks() {
  const activeTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'pending' && !task.isArchived
    )
  )

  const completedTasks = computed(() =>
    tasks.value.filter(task =>
      task.status === 'completed' && !task.isArchived
    )
  )

  function addTask(task) {
    tasks.value.push({
      ...task,
      id: crypto.randomUUID(),
      status: 'pending',
      isArchived: false,
      createdAt: new Date().toISOString()
    })
  }

  function completeTask(taskId, completion) {
    const task = tasks.value.find(item => item.id === taskId)

    if (!task || task.isArchived || task.status !== 'pending') {
      return false
    }

    history.value.push({
      id: crypto.randomUUID(),
      taskId: task.id,
      taskName: task.name,
      category: task.category,
      completedDate: completion.completedDate,
      cost: Number(completion.cost || 0),
      notes: completion.notes.trim()
    })

    if (task.isRecurring) {
      task.dueDate = nextDueDate(
        task.dueDate,
        task.recurrenceInterval,
        task.recurrenceUnit
      )

      // Keep moving forward if the task is still overdue.
      while (task.dueDate <= completion.completedDate) {
        task.dueDate = nextDueDate(
          task.dueDate,
          task.recurrenceInterval,
          task.recurrenceUnit
        )
      }
    } else {
      task.status = 'completed'
    }

    return true
  }

  function updateTask(taskId, updatedData) {
    const task = tasks.value.find(item => item.id === taskId)

    if (!task || task.isArchived) {
      return false
    }

    Object.assign(task, {
      name: updatedData.name,
      category: updatedData.category,
      dueDate: updatedData.dueDate,
      description: updatedData.description,
      isRecurring: updatedData.isRecurring,
      recurrenceInterval: updatedData.recurrenceInterval,
      recurrenceUnit: updatedData.recurrenceUnit
    })

    return true
  }

  function archiveTask(taskId) {
    const task = tasks.value.find(item => item.id === taskId)

    if (!task || task.isArchived) {
      return false
    }

    task.isArchived = true
    return true
  }

  function restoreTask(taskId) {
    const task = tasks.value.find(item => item.id === taskId)

    if (!task || !task.isArchived) {
      return false
    }

    task.isArchived = false
    return true
  }

  return {
    tasks,
    history,
    activeTasks,
    completedTasks,
    addTask,
    completeTask,
    updateTask,
    archiveTask,
    restoreTask
  }
}