<script setup>
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

// Example tasks until we connect the database.
const tasks = ref([
  {
    id: 1,
    name: 'Replace HVAC Filter',
    category: 'HVAC',
    dueDate: '2026-11-15',
    status: 'pending'
  },
  {
    id: 2,
    name: 'Clean Gutters',
    category: 'Exterior',
    dueDate: '2026-11-01',
    status: 'pending'
  },
  {
    id: 3,
    name: 'Test Smoke Detectors',
    category: 'Safety',
    dueDate: '2026-12-01',
    status: 'pending'
  },
  {
    id: 4,
    name: 'Check Water Heater',
    category: 'Plumbing',
    dueDate: '2026-11-20',
    status: 'pending'
  },
  {
    id: 5,
    name: 'Clean Dryer Vent',
    category: 'Appliances',
    dueDate: '2026-10-20',
    status: 'completed'
  },
  {
    id: 6,
    name: 'Inspect Door Seals',
    category: 'Exterior',
    dueDate: '2026-10-25',
    status: 'completed'
  }
])

// Get today's local date in YYYY-MM-DD format.
const today = new Date()
const todayString = [
  today.getFullYear(),
  String(today.getMonth() + 1).padStart(2, '0'),
  String(today.getDate()).padStart(2, '0')
].join('-')

const upcomingCount = computed(() =>
  tasks.value.filter(task =>
    task.status === 'pending' &&
    task.dueDate >= todayString
  ).length
)

const overdueCount = computed(() =>
  tasks.value.filter(task =>
    task.status === 'pending' &&
    task.dueDate < todayString
  ).length
)

const completedCount = computed(() =>
  tasks.value.filter(task =>
    task.status === 'completed'
  ).length
)

const activeTasks = computed(() =>
  tasks.value
    .filter(task => task.status === 'pending')
    .sort((a, b) => a.dueDate.localeCompare(b.dueDate))
)

function getTaskStatus(task) {
  if (task.status === 'completed') return 'Completed'
  if (task.dueDate < todayString) return 'Overdue'
  return 'Upcoming'
}

function formatDate(date) {
  return new Date(`${date}T00:00:00`).toLocaleDateString(
    'en-US',
    {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    }
  )
}
</script>

<template>
  <div class="dashboard">
    <div class="dashboard-header">
      <div>
        <h1>Dashboard</h1>
        <p>Keep track of your home maintenance tasks.</p>
      </div>

      <RouterLink to="/tasks/new" class="add-button">
        + Add Task
      </RouterLink>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <h3>Upcoming Tasks</h3>
        <span class="stat-number upcoming">
          {{ upcomingCount }}
        </span>
      </div>

      <div class="stat-card">
        <h3>Overdue Tasks</h3>
        <span class="stat-number overdue">
          {{ overdueCount }}
        </span>
      </div>

      <div class="stat-card">
        <h3>Completed Tasks</h3>
        <span class="stat-number completed">
          {{ completedCount }}
        </span>
      </div>
    </div>

    <section class="tasks-section">
      <div class="section-header">
        <h2>Maintenance Tasks</h2>
      </div>

      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Task</th>
              <th>Category</th>
              <th>Due Date</th>
              <th>Status</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="task in activeTasks" :key="task.id">
              <td>{{ task.name }}</td>
              <td>{{ task.category }}</td>
              <td>{{ formatDate(task.dueDate) }}</td>
              <td>
                <span
                  class="status"
                  :class="getTaskStatus(task).toLowerCase()"
                >
                  {{ getTaskStatus(task) }}
                </span>
              </td>
            </tr>

            <tr v-if="activeTasks.length === 0">
              <td colspan="4" class="empty-message">
                No active maintenance tasks found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</template>

<style scoped>
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  margin-bottom: 30px;
}

.dashboard-header h1 {
  margin: 0 0 8px;
}

.dashboard-header p {
  margin: 0;
}

.add-button {
  background: #2563eb;
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
}

.add-button:hover {
  background: #1d4ed8;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: white;
  padding: 24px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
}

.stat-card h3 {
  font-size: 16px;
  color: #6b7280;
  margin: 0 0 12px;
}

.stat-number {
  font-size: 36px;
  font-weight: bold;
}

.upcoming {
  color: #2563eb;
}

.overdue {
  color: #dc2626;
}

.completed {
  color: #16a34a;
}

.tasks-section {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  overflow: hidden;
}

.section-header {
  padding: 20px 24px;
  border-bottom: 1px solid #e5e7eb;
}

.section-header h2 {
  margin: 0;
  font-size: 20px;
}

.table-container {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}

th, td {
  padding: 16px 24px;
  border-bottom: 1px solid #e5e7eb;
}

th {
  background: #f9fafb;
  font-size: 14px;
  color: #6b7280;
}

td {
  font-size: 14px;
}

.status {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.status.upcoming {
  background: #dbeafe;
  color: #1d4ed8;
}

.status.overdue {
  background: #fee2e2;
  color: #b91c1c;
}

.empty-message {
  text-align: center;
  color: #6b7280;
  padding: 30px;
}

@media (max-width: 700px) {
  .dashboard-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }

  th, td {
    padding: 12px;
  }
}
</style>