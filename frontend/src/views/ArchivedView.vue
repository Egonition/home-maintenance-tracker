<script setup>
import { computed } from 'vue'
import { useTasks } from '../composables/useTasks'

const { tasks, restoreTask } = useTasks()

const archivedTasks = computed(() =>
  tasks.value.filter(task => task.isArchived)
)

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
  <div class="archived-page">
    <h1>Archived Tasks</h1>
    <p>View and restore maintenance tasks you've archived.</p>

    <div class="archive-card">
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Task</th>
              <th>Category</th>
              <th>Due Date</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="task in archivedTasks"
              :key="task.id"
            >
              <td>{{ task.name }}</td>
              <td>{{ task.category }}</td>
              <td>{{ formatDate(task.dueDate) }}</td>
              <td>
                <button
                  class="restore-button"
                  @click="restoreTask(task.id)"
                >
                  Restore
                </button>
              </td>
            </tr>

            <tr v-if="archivedTasks.length === 0">
              <td colspan="4" class="empty-message">
                No archived tasks found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<style scoped>
.archived-page h1 {
  margin-bottom: 8px;
}

.archive-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  margin-top: 28px;
  overflow: hidden;
}

.table-container {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}

th,
td {
  padding: 16px 20px;
  border-bottom: 1px solid #e5e7eb;
  font-size: 14px;
}

th {
  background: #f9fafb;
  color: #6b7280;
}

.restore-button {
  background: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 14px;
  cursor: pointer;
}

.restore-button:hover {
  background: #1d4ed8;
}

.empty-message {
  text-align: center;
  color: #6b7280;
}
</style>