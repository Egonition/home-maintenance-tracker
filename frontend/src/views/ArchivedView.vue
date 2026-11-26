<script setup>
// List archived maintenance tasks and allow users to restore them.
import { onMounted } from 'vue'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'

const { archivedTasks, loading, saving, error, loadData, restoreTask } = useMaintenanceApi()

// Load the latest records when the page opens.
onMounted(loadData)

// Restore a task only when no load or save is running.
async function handleRestore(taskId) {
  if (saving.value || loading.value) return
  await restoreTask(taskId)
}

// Format the stored date using local midnight to avoid shifting the day.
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
      <div class="table-container" tabindex="0" role="region" aria-label="Archived tasks table, scroll horizontally if needed">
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
            <!-- Show an error and allow another attempt to load records. -->
            <tr v-if="error">
              <td colspan="4" class="empty-message" role="alert">
                {{ error }}
                <button type="button" class="retry-button" :disabled="loading || saving" @click="loadData">
                  Retry
                </button>
              </td>
            </tr>
            <!-- Show loading feedback before displaying the records. -->
            <tr v-if="loading">
              <td colspan="4" class="empty-message" role="status">
                Loading archived tasks...
              </td>
            </tr>
            <!-- List archived tasks with a restore button for each one. -->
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

/* Style the container around archived tasks. */
.archive-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 10px;
  margin-top: 28px;
  overflow: hidden;
}

/* Allow wide tables to scroll without widening the page. */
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
  border-bottom: 1px solid var(--border);
  font-size: 14px;
}

th {
  background: var(--surface-muted);
  color: var(--muted);
}

.restore-button {
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 8px 14px;
  cursor: pointer;
}

.restore-button:hover {
  background: var(--primary-hover);
}

.empty-message {
  text-align: center;
  color: var(--muted);
}
.retry-button {
  margin-left: 10px;
  padding: 6px 12px;
  border: 1px solid var(--input-border);
  border-radius: 8px;
  background: white;
  color: var(--primary);
  cursor: pointer;
}

/* Make unavailable buttons look inactive. */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.archive-card { border-radius: var(--radius); box-shadow: var(--shadow); }

/* Adjust the layout for tablets and smaller screens. */
@media (max-width: 1023px) { table { min-width: 600px; } }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) { th, td { padding: 12px; } td { overflow-wrap: anywhere; } .retry-button { min-height: 44px; } .restore-button { min-height: 44px; } }
</style>