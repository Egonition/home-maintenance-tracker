<script setup>
// Display completed maintenance records and allow searching by task name.
import { computed, onMounted, ref } from 'vue'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'

const { history, loading, error, loadData } = useMaintenanceApi()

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
              </tr>

              <tr v-if="!error && filteredHistory.length === 0">
                <td colspan="5" class="empty-message">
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

.history-card { border-radius: var(--radius); box-shadow: var(--shadow); } .history-toolbar { background: var(--surface); } td:last-child { overflow-wrap: anywhere; }

/* Adjust the layout for tablets and smaller screens. */
@media (max-width: 1023px) { table { min-width: 640px; } }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) { th, td { padding: 12px; } td { overflow-wrap: anywhere; } .retry-button { min-height: 44px; } .history-toolbar { padding: 14px; } .history-toolbar input { max-width: none; font-size: 16px; } }
</style>