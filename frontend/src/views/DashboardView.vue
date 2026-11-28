<script setup>
// Display maintenance totals, pending tasks and the task completion form.
import { computed, onMounted, reactive, ref } from 'vue'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'

const {
  history,
  activeTasks,
  loading,
  saving,
  error,
  loadData,
  completeTask,
  archiveTask,
  deleteTask,
} = useMaintenanceApi()

// Build a date string from the browser local date.
function getToday() {
  const date = new Date()

  return [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0')
  ].join('-')
}

// Use the date when this page opens for dashboard status calculations.
const today = getToday()

// Count pending tasks due today or later.
const upcomingCount = computed(() =>
  activeTasks.value.filter(task =>
    task.dueDate >= today
  ).length
)

// Count pending tasks with a past due date.
const overdueCount = computed(() =>
  activeTasks.value.filter(task =>
    task.dueDate < today
  ).length
)

// Count maintenance history entries, including repeated completions.
const completedCount = computed(() =>
  history.value.length
)

// Sort a copy of the pending tasks by due date.
const sortedTasks = computed(() =>
  [...activeTasks.value].sort((a, b) =>
    a.dueDate.localeCompare(b.dueDate)
  )
)

// Track the selected task and completion dialog state.
const selectedTask = ref(null)
const showCompletionModal = ref(false)
const completionError = ref('')

// Store the completion date, optional cost and notes.
const completionForm = reactive({
  completedDate: today,
  cost: '',
  notes: ''
})

// Load the latest maintenance records when the dashboard opens.
onMounted(loadData)

// Choose a status label based on the due date.
function getTaskStatus(task) {
  if (task.dueDate < today) {
    return 'Overdue'
  }

  if (task.dueDate === today) {
    return 'Due Today'
  }

  return 'Upcoming'
}

// Reset the form for the selected task before opening the dialog.
function openCompletionModal(task) {
  selectedTask.value = task

  completionForm.completedDate = getToday()
  completionForm.cost = ''
  completionForm.notes = ''

  completionError.value = ''
  showCompletionModal.value = true
}

// Keep the dialog open while a save is running.
function closeCompletionModal() {
  if (saving.value) {
    return
  }

  showCompletionModal.value = false
  selectedTask.value = null
  completionError.value = ''
}

// Validate completion details before sending them to the backend.
async function handleCompleteTask() {
  completionError.value = ''

  if (!selectedTask.value || saving.value) {
    return
  }

  if (!completionForm.completedDate) {
    completionError.value =
      'Please select a completion date.'

    return
  }

  if (completionForm.completedDate > getToday()) {
    completionError.value =
      'Completion date cannot be in the future.'

    return
  }

  // Allow an empty cost or a valid nonnegative number.
  const cost = completionForm.cost

  if (
    cost !== '' &&
    (
      !Number.isFinite(Number(cost)) ||
      Number(cost) < 0
    )
  ) {
    completionError.value =
      'Please enter a valid maintenance cost.'

    return
  }

  // Save the completion through the shared maintenance API.
  const success = await completeTask(
    selectedTask.value.id,
    {
      completedDate: completionForm.completedDate,
      cost: cost === '' ? 0 : cost,
      notes: completionForm.notes.trim()
    }
  )

  if (!success) {
    completionError.value =
      error.value || 'Unable to complete task.'

    return
  }

  closeCompletionModal()
}

// Ask for confirmation before hiding a task from the active list.
async function handleArchiveTask(task) {
  if (saving.value) {
    return
  }

  const confirmed = window.confirm(
    `Are you sure you want to archive "${task.name}"?`
  )

  if (!confirmed) {
    return
  }

  await archiveTask(task.id)
}

// Confirm before permanently deleting a task and its history.
async function handleDeleteTask(task) {
  if (saving.value || loading.value) {
    return
  }

  const confirmed = window.confirm(
    `Are you sure you want to permanently delete "${task.name}"?\n\n` +
    'All associated maintenance history will also be deleted. ' +
    'This action cannot be undone.'
  )

  if (!confirmed) {
    return
  }

  await deleteTask(task.id)
}
</script>

<template>
  <section class="dashboard">
    <!-- Page heading and shortcut to create a task. -->
    <div class="dashboard-header">
      <div>
        <h1>Maintenance Dashboard</h1>

        <p>
          Manage and track your home maintenance tasks.
        </p>
      </div>

      <RouterLink
        to="/tasks/new"
        class="add-button"
      >
        + Add Task
      </RouterLink>
    </div>

    <!-- Show request errors and provide a retry button. -->
    <div v-if="error" class="error-message">
      {{ error }}

      <button
        type="button"
        :disabled="loading || saving"
        @click="loadData"
      >
        Retry
      </button>
    </div>

    <div v-if="loading" class="loading-message">
      Loading maintenance tasks...
    </div>

    <template v-else>
      <!-- Display totals calculated from shared maintenance records. -->
      <div class="stats-grid">
        <div class="stat-card">
          <h3>Upcoming Tasks</h3>
          <p class="stat-number upcoming">{{ upcomingCount }}</p>
        </div>

        <div
          class="stat-card"
          :class="{ 'has-overdue': overdueCount > 0 }"
        >
          <h3>Overdue Tasks</h3>
          <p class="stat-number overdue">{{ overdueCount }}</p>
        </div>

        <div class="stat-card">
          <h3>Completed Maintenance</h3>
          <p class="stat-number completed">{{ completedCount }}</p>
        </div>
      </div>

      <!-- List pending tasks and their available actions. -->
      <div class="tasks-section">
        <div class="section-header">
          <h2>Maintenance Tasks</h2>
        </div>

        <p
          v-if="!sortedTasks.length && !error"
          class="empty-message"
        >
          No maintenance tasks found.
        </p>

        <div
          v-if="sortedTasks.length"
          class="table-container" tabindex="0" role="region" aria-label="Maintenance tasks table, scroll horizontally if needed"
        >
          <table class="task-table">
            <thead>
              <tr>
                <th>Task</th>
                <th>Category</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="task in sortedTasks"
                :key="task.id"
                :class="{
                  'overdue-row': getTaskStatus(task) === 'Overdue'
                }"
              >
                <td>
                  {{ task.name }}

                  <small v-if="task.isRecurring">
                    (Recurring)
                  </small>
                </td>

                <td>{{ task.category }}</td>

                <td>{{ task.dueDate }}</td>

                <td>
                  <span
                    class="status"
                    :class="{
                      overdue: getTaskStatus(task) === 'Overdue',
                      upcoming: getTaskStatus(task) === 'Upcoming',
                      'due-today': getTaskStatus(task) === 'Due Today'
                    }"
                  >
                    {{ getTaskStatus(task) }}
                  </span>
                </td>

                <!-- Provide edit, complete and archive actions for each task. -->
                <td class="task-actions">
                  <RouterLink
                    :to="`/tasks/${task.id}/edit`"
                    class="edit-button"
                  >
                    Edit
                  </RouterLink>

                  <button
                    class="complete-button"
                    :disabled="saving"
                    @click="openCompletionModal(task)"
                  >
                    Complete
                  </button>

                  <button
                    class="archive-button"
                    :disabled="saving"
                    @click="handleArchiveTask(task)"
                  >
                    Archive
                  </button>

                  <button
                    type="button"
                    class="delete-button"
                    :disabled="saving || loading"
                    @click="handleDeleteTask(task)"
                  >
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>

    <div
      v-if="showCompletionModal"
      class="modal-overlay"
    >
      <div
        class="completion-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="completion-title"
      >
        <h2 id="completion-title">
          Complete Maintenance Task
        </h2>

        <p>{{ selectedTask?.name }}</p>

        <div
          v-if="completionError"
          class="completion-error"
        >
          {{ completionError }}
        </div>

        <!-- Submit completion details without reloading the page. -->
        <form @submit.prevent="handleCompleteTask">
          <div class="modal-field">
            <label for="completedDate">
              Completion Date
            </label>

            <input
              id="completedDate"
              v-model="completionForm.completedDate"
              type="date"
              :max="getToday()"
              :disabled="saving"
              required
            />
          </div>

          <div class="modal-field">
            <label for="cost">Maintenance Cost ($)</label>

            <input
              id="cost"
              v-model="completionForm.cost"
              type="number"
              min="0"
              max="99999999.99"
              step="0.01"
              placeholder="0.00"
              :disabled="saving"
            />
          </div>

          <div class="modal-field">
            <label for="notes">Notes</label>

            <textarea
              id="notes"
              v-model="completionForm.notes"
              rows="4"
              :disabled="saving"
            ></textarea>
          </div>

          <div class="modal-actions">
            <button
              type="button"
              class="cancel-button"
              :disabled="saving"
              @click="closeCompletionModal"
            >
              Cancel
            </button>

            <button
              type="submit"
              class="save-completion-button"
              :disabled="saving"
            >
              {{ saving ? 'Saving...' : 'Complete Task' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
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
  background: var(--primary);
  color: white;
  padding: 12px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
}

.add-button:hover {
  background: var(--primary-hover);
}

/* Arrange the dashboard summary cards in columns. */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 30px;
}

/* Style the cards that show maintenance totals. */
.stat-card {
  background: white;
  padding: 24px;
  border: 1px solid var(--border);
  border-radius: 10px;
}

.stat-card h3 {
  font-size: 16px;
  color: var(--muted);
  margin: 0 0 12px;
}

.stat-number {
  font-size: 36px;
  font-weight: bold;
}

.upcoming {
  color: var(--primary);
}

.overdue {
  color: #dc2626;
}

.completed {
  color: #16a34a;
}

.tasks-section {
  background: white;
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}

.section-header {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border);
}

.section-header h2 {
  margin: 0;
  font-size: 20px;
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

th, td {
  padding: 16px 24px;
  border-bottom: 1px solid var(--border);
}

th {
  background: var(--surface-muted);
  font-size: 14px;
  color: var(--muted);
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
  color: var(--primary-hover);
}

.status.overdue {
  background: #dc2626;
  color: white;
  font-weight: 700;
}

.empty-message {
  text-align: center;
  color: var(--muted);
  padding: 30px;
}

/* Adjust the layout for smaller screens. */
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


.complete-button {
  background: #16a34a;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 8px 14px;
  cursor: pointer;
}

.complete-button:hover {
  background: #15803d;
}

/* Cover the page behind the completion form. */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
  z-index: 1000;
}

/* Style the completion dialog and limit its size. */
.completion-modal {
  background: white;
  width: 100%;
  max-width: 480px;
  max-height: 90vh;
  overflow-y: auto;
  padding: 28px;
  border-radius: 10px;
}

.completion-modal h2 {
  margin: 0 0 8px;
}

.completion-modal > p {
  margin-bottom: 24px;
}

/* Space the fields in the completion form. */
.modal-field {
  margin-bottom: 18px;
}

.modal-field label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
}

.modal-field input,
.modal-field textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid var(--input-border);
  border-radius: 8px;
}

/* Arrange the completion and cancel buttons. */
.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 24px;
}

.cancel-button,
.save-completion-button {
  padding: 10px 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}

.cancel-button {
  background: var(--border);
  color: var(--secondary-text);
}

.save-completion-button {
  background: var(--primary);
  color: white;
}

.completion-error {
  color: #b91c1c;
}

/* Keep task buttons inside their table cell. */
.task-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.edit-button,
.archive-button {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 14px;
  text-decoration: none;
  cursor: pointer;
}

.edit-button {
  background: #e0e7ff;
  color: #3730a3;
}

.archive-button {
  background: var(--surface-muted);
  color: var(--secondary-text);
  border: 1px solid var(--input-border);
}

.archive-button:hover {
  background: var(--border);
}

/* Style the permanent delete action. */
.delete-button {
  background: #fef2f2;
  color: #b91c1c;
  border: 1px solid #fecaca;
  border-radius: 8px;
  padding: 8px 14px;
  font-size: 14px;
  cursor: pointer;
}

.delete-button:hover:not(:disabled) {
  background: #fee2e2;
}

.stat-number {
  margin: 0;
}

.status.due-today {
  background: #fef3c7;
  color: #92400e;
}

.modal-field input,
.modal-field textarea,
.completion-modal {
  box-sizing: border-box;
}

/* Make unavailable buttons look inactive. */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.stat-card, .tasks-section { box-shadow: var(--shadow); border-radius: var(--radius); } .stat-card { border-top: 3px solid var(--primary); } .stat-card:nth-child(2) { border-top-color: #dc2626; } .stat-card:nth-child(3) { border-top-color: #15803d; } .stat-card h3 { font-size: 14px; font-weight: 600; } .stat-number { font-size: 38px; letter-spacing: -.04em; } .stat-number.completed { color: #15803d; } .complete-button { background: #15803d; } .complete-button:hover { background: #166534; } .edit-button { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; } .edit-button:hover { background: #dbeafe; } .task-actions { display: table-cell; } .task-actions > * { display: inline-block; margin: 3px 4px 3px 0; vertical-align: middle; } .completion-modal { border-radius: var(--radius); box-shadow: 0 20px 60px #0f172a40; } .modal-overlay { background: #0f172a99; } .modal-field textarea { resize: vertical; } .save-completion-button:hover { background: var(--primary-hover); } .error-message button { margin-left: 10px; }

.stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
/* Allow long task names to wrap. */
.task-table td:first-child { overflow-wrap: anywhere; }
/* Adjust the layout for tablet-sized screens. */
@media (min-width: 768px) and (max-width: 1023px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
/* Adjust the layout for tablets and smaller screens. */
@media (max-width: 1023px) { .task-table { min-width: 720px; } }
/* Adjust the layout for smaller screens. */
@media (max-width: 767px) {
  .dashboard-header { flex-direction: column; align-items: stretch; gap: 14px; margin-bottom: 20px; }
  .add-button { text-align: center; min-height: 44px; }
  .stats-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; margin-bottom: 20px; }
  .stat-card { padding: 16px; }
  .section-header { padding: 16px; }
  .task-table th, .task-table td { padding: 12px; }
  .task-actions > * { min-height: 44px; padding: 11px 12px; }
  .modal-overlay { padding: 12px; }
  .completion-modal { padding: 18px; max-height: calc(100vh - 24px); max-height: calc(100dvh - 24px); }
  .modal-field input, .modal-field textarea { font-size: 16px; }
  .modal-actions { flex-wrap: wrap; }
  .modal-actions button { flex: 1 1 120px; min-height: 44px; }
}

/* Highlight overdue maintenance tasks. */
.task-table .overdue-row td {
  background: #fef2f2;
}

.task-table .overdue-row td:first-child {
  box-shadow: inset 4px 0 0 #dc2626;
  font-weight: 600;
}

.task-table .overdue-row td:nth-child(3) {
  color: #b91c1c;
  font-weight: 600;
}

/* Emphasize the overdue card when tasks require attention. */
.stat-card.has-overdue {
  background: #fef2f2;
  border-color: #fca5a5;
  border-top-color: #dc2626;
}

.stat-card.has-overdue h3 {
  color: #b91c1c;
}
</style>