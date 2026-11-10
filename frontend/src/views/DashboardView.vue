<script setup>
import { computed, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { useTasks } from '../composables/useTasks'

const { tasks, history, completeTask, archiveTask } = useTasks()

const selectedTask = ref(null)
const completionError = ref('')

function getLocalDate() {
  const date = new Date()

  return [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0')
  ].join('-')
}

const completionForm = reactive({
  completedDate: getLocalDate(),
  cost: '',
  notes: ''
})

function openCompletion(task) {
  selectedTask.value = task
  completionError.value = ''
  completionForm.completedDate = getLocalDate()
  completionForm.cost = ''
  completionForm.notes = ''
}

function closeCompletion() {
  selectedTask.value = null
}

function saveCompletion() {
  completionError.value = ''

  if (!completionForm.completedDate) {
    completionError.value = 'Please enter a completion date.'
    return
  }

  if (
    completionForm.cost !== '' &&
    (!Number.isFinite(Number(completionForm.cost)) ||
      Number(completionForm.cost) < 0)
  ) {
    completionError.value = 'Please enter a valid cost.'
    return
  }

  const success = completeTask(selectedTask.value.id, {
    completedDate: completionForm.completedDate,
    cost: completionForm.cost,
    notes: completionForm.notes
  })

  if (success) {
    closeCompletion()
  } else {
    completionError.value = 'Unable to complete this task.'
  }
}

function confirmArchive(task) {
  const confirmed = window.confirm(
    `Are you sure you want to archive "${task.name}"?`
  )

  if (confirmed) {
    archiveTask(task.id)
  }
}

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

const completedCount = computed(() => history.value.length)

const activeTasks = computed(() =>
  tasks.value
    .filter(task =>
      !task.isArchived && task.status === 'pending'
    )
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
              <th>Actions</th>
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
              <td>
                <div class="task-actions">
                  <RouterLink
                    :to="`/tasks/${task.id}/edit`"
                    class="edit-button"
                  >
                    Edit
                  </RouterLink>

                  <button
                    type="button"
                    class="complete-button"
                    @click="openCompletion(task)"
                  >
                    Complete
                  </button>

                  <button
                    type="button"
                    class="archive-button"
                    @click="confirmArchive(task)"
                  >
                    Archive
                  </button>
                </div>
              </td>
            </tr>

            <tr v-if="activeTasks.length === 0">
              <td colspan="5" class="empty-message">
                No active maintenance tasks found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
    <div
      v-if="selectedTask"
      class="modal-overlay"
      @click.self="closeCompletion"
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

        <p>{{ selectedTask.name }}</p>

        <form @submit.prevent="saveCompletion">
          <div class="modal-field">
            <label for="completed-date">Completion Date</label>
            <input
              id="completed-date"
              v-model="completionForm.completedDate"
              type="date"
              required
            />
          </div>

          <div class="modal-field">
            <label for="completion-cost">Cost ($)</label>
            <input
              id="completion-cost"
              v-model="completionForm.cost"
              type="number"
              min="0"
              step="0.01"
              placeholder="0.00"
            />
          </div>

          <div class="modal-field">
            <label for="completion-notes">Notes</label>
            <textarea
              id="completion-notes"
              v-model="completionForm.notes"
              rows="3"
              placeholder="Add any notes about the work..."
            ></textarea>
          </div>

          <p v-if="completionError" class="completion-error" role="alert">
            {{ completionError }}
          </p>

          <div class="modal-actions">
            <button
              type="button"
              class="cancel-button"
              @click="closeCompletion"
            >
              Cancel
            </button>

            <button type="submit" class="save-completion-button">
              Save Completion
            </button>
          </div>
        </form>
      </div>
    </div>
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


.complete-button {
  background: #16a34a;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 14px;
  cursor: pointer;
}

.complete-button:hover {
  background: #15803d;
}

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
  border: 1px solid #d1d5db;
  border-radius: 6px;
}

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
  border-radius: 6px;
  cursor: pointer;
}

.cancel-button {
  background: #e5e7eb;
  color: #374151;
}

.save-completion-button {
  background: #2563eb;
  color: white;
}

.completion-error {
  color: #b91c1c;
}


.task-actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.edit-button,
.archive-button {
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 14px;
  text-decoration: none;
  cursor: pointer;
}

.edit-button {
  background: #e0e7ff;
  color: #3730a3;
}

.archive-button {
  background: #f3f4f6;
  color: #374151;
  border: 1px solid #d1d5db;
}

.archive-button:hover {
  background: #e5e7eb;
}


</style>