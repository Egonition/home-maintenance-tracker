import { computed, ref, watch } from 'vue'

const STORAGE_KEY = 'home-maintenance-tasks'

function loadTasks() {
  try {
    const saved = localStorage.getItem(STORAGE_KEY)
    return saved ? JSON.parse(saved) : []
  } catch {
    return []
  }
}

const tasks = ref(loadTasks())

watch(
  tasks,
  (updatedTasks) => {
    localStorage.setItem(
      STORAGE_KEY,
      JSON.stringify(updatedTasks)
    )
  },
  { deep: true }
)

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

  return {
    tasks,
    activeTasks,
    completedTasks,
    addTask
  }
}
