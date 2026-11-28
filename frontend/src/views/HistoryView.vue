<script setup>
// Display completed maintenance records and allow searching by task name.
import { computed, onMounted, ref } from 'vue'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'

const {
  history,
  loading,
  saving,
  error,
  loadData,
  deleteHistory,
  clearHistory
} = useMaintenanceApi()

// Load the latest history when the page opens.
onMounted(loadData)

// Store the search text entered by the user.
const search = ref('')

// Match task names without case sensitivity and show newest dates first.
const filteredHistory = computed(() =>
  history.value
    .filter(record =>
      record.taskName.toLowerCase().includes(
        search.value.toLowerCase()
      )
    )
    .sort((a, b) =>
      b.completedDate.localeCompare(a.completedDate)
    )
)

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

// Display the saved cost in US dollars.
function formatCost(cost) {
  return Number(cost).toLocaleString('en-US', {
    style: 'currency',
    currency: 'USD'
  })
}

// Confirm before permanently deleting a history record.
async function handleDeleteHistory(record) {
  if (saving.value || loading.value) {
    return
  }

  const confirmed = window.confirm(
    `Are you sure you want to delete the maintenance record for "${record.taskName}"?\n\n` +
    'The associated cost and notes will also be deleted.\n\n' +
    'Completed, non-recurring tasks that are not archived will be removed if no history remains.\n\n' +
    'This action cannot be undone.'
  )

  if (!confirmed) {
    return
  }

  await deleteHistory(record.id)
}

// Confirm before permanently clearing all maintenance history.
async function handleClearHistory() {
  if (saving.value || loading.value || !history.value.length) {
    return
  }

  const confirmed = window.confirm(
    `Are you sure you want to permanently delete all ${history.value.length} maintenance history records?\n\n` +
    'All recorded costs and notes will be deleted, including records not shown in the current search.\n\n' +
    'Completed, non-recurring tasks that are not archived will also be removed.\n\n' +
    'Active, recurring and archived tasks will be preserved.\n\n' +
    'This action cannot be undone.'
  )

  if (!confirmed) {
    return
  }

  await clearHistory()
}
</script>

<template>
  <div class="history-page">
    <div class="page-header">
      <h1>Maintenance History</h1>
      <p>Review maintenance work you've completed.</p>
    </div>

    <div class="history-card">
      <!-- Update the search results as the user types. -->
      <div class="history-toolbar">
        <input
          v-model="search"
          type="search"
          placeholder="Search completed tasks..."
          aria-label="Search completed tasks"
        />

        <button
          type="button"
          class="clear-history-button"
          :disabled="saving || loading || !history.length"
          @click="handleClearHistory"
        >
          Clear History
        </button>
      </div>

      <div class="table-container" tabindex="0" role="region" aria-label="Maintenance history table, scroll horizontally if needed">
        <table>
          <thead>
            <tr>
              <th>Task</th>
              <th>Category</th>
              <th>Completed</th>
              <th>Cost</th>
              <th>Notes</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            <!-- Show a request error with a retry option. -->
            <tr v-if="error">
              <td colspan="5" class="empty-message" role="alert">
                {{ error }}
                <button type="button" class="retry-button" :disabled="loading" @click="loadData">
                  Retry
                </button>
              </td>
            </tr>
            <!-- Show loading feedback while records are retrieved. -->
            <tr v-if="loading">
              <td colspan="5" class="empty-message" role="status">
                Loading maintenance history...
              </td>
            </tr>
            <!-- Display matching records or an empty message. -->
            <template v-else>
              <tr
                v-for="record in filteredHistory"
                :key="record.id"
              >
                <td>{{ record.taskName }}</td>
                <td>{{ record.category }}</td>
                <td>{{ formatDate(record.completedDate) }}</td>
                <td>{{ formatCost(record.cost) }}</td>
                <td>{{ record.notes || '—' }}</td>
                <td class="history-actions">
                  <button
                    type="button"
                    class="delete-button"
                    :disabled="saving || loading"
                    @click="handleDeleteHistory(record)"
                  >
                    Delete
                  </button>
                </td>
              </tr>

              <tr v-if="!error && filteredHistory.length === 0">
                <td colspan="6" class="empty-message">
                  No maintenance history found.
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
.page-header {
  margin-bottom: 28px;
}

.page-header h1 {
  margin-bottom: 8px;
}

/* Style the container around maintenance history. */
.history-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}

/* Arrange the history search controls. */
.history-toolbar {
  padding: 20px;
  border-bottom: 1px solid var(--border);
}

.history-toolbar input {
  width: 100%;
  max-width: 350px;
  padding: 12px;
  border: 1px solid var(--input-border);
  border-radius: 8px;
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

.empty-message {
  text-align: center;
  padding: 30px;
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

.history-card { border-radius: var(--radius); box-shadow: var(--shadow); } .history-toolbar { background: var(--surface); } td:nth-child(5) { overflow-wrap: anywhere; }

/* Adjust the layout for tablets and smaller screens. */
@media (max-width: 1023px) { table { min-width: 640px; } }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) { th, td { padding: 12px; } td { overflow-wrap: anywhere; } .retry-button { min-height: 44px; } .history-toolbar { padding: 14px; } .history-toolbar input { max-width: none; font-size: 16px; } }

/* Arrange the search field and clear history button. */
.history-toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
}

/* Style permanent deletion actions. */
.delete-button,
.clear-history-button {
  background: #fef2f2;
  color: #b91c1c;
  border: 1px solid #fecaca;
  border-radius: 8px;
  padding: 8px 14px;
  font-size: 14px;
  cursor: pointer;
  white-space: nowrap;
}

.delete-button:hover:not(:disabled),
.clear-history-button:hover:not(:disabled) {
  background: #fee2e2;
}

.clear-history-button {
  padding: 12px 16px;
  font-weight: 600;
}

.history-actions {
  white-space: nowrap;
}

/* Adjust the table for the additional actions column. */
@media (max-width: 1023px) {
  table {
    min-width: 760px;
  }
}

/* Stack the toolbar controls on smaller screens. */
@media (max-width: 767px) {
  .history-toolbar {
    flex-direction: column;
    align-items: stretch;
  }

  .history-toolbar input {
    box-sizing: border-box;
  }

  .delete-button,
  .clear-history-button {
    min-height: 44px;
  }
}
</style>