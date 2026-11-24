<script setup>
import { onMounted } from 'vue'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'

const { archivedTasks, loading, saving, error, loadData, restoreTask } = useMaintenanceApi()

onMounted(loadData)

async function handleRestore(taskId) {
  if (saving.value || loading.value) return
  await restoreTask(taskId)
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
            <tr v-if="error">
              <td colspan="4" class="empty-message" role="alert">
                {{ error }}
                <button type="button" class="retry-button" :disabled="loading || saving" @click="loadData">
                  Retry
                </button>
              </td>
            </tr>
            <tr v-if="loading">
              <td colspan="4" class="empty-message" role="status">
                Loading archived tasks...
              </td>
            </tr>
            <template v-else>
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
                    :disabled="saving || loading"
                    @click="handleRestore(task.id)"
                  >
                    {{ saving ? 'Please wait...' : 'Restore' }}
                  </button>
                </td>
              </tr>

              <tr v-if="!error && archivedTasks.length === 0">
                <td colspan="4" class="empty-message">
                  No archived tasks found.
                </td>
              </tr>
            </template>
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
.retry-button {
  margin-left: 10px;
  padding: 6px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: white;
  color: #2563eb;
  cursor: pointer;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>