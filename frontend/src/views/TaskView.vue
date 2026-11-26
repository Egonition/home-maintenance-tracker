
<script setup>
// Use one form to create new maintenance tasks or edit existing tasks.
import { computed, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useMaintenanceApi } from '../composables/useMaintenanceApi.js'
import { apiRequest } from '../services/api.js'

const route = useRoute()
const router = useRouter()

const {
  tasks,
  saving,
  error: apiError,
  loadData,
  addTask,
  updateTask
} = useMaintenanceApi()

// Track form errors, category loading and whether the form is ready.
const error = ref('')
const categories = ref([])
const categoriesLoading = ref(true)
const categoriesError = ref('')
const pageLoading = ref(true)
// Set default values for a new maintenance task.
const formReady = ref(false)

// Identify the latest form load so an older response cannot fill the wrong form.
let formVersion = 0

// A task ID in the URL means the user is editing an existing task.
const isEditing = computed(() =>
  Boolean(route.params.id)
)

// Find the selected task in the current user records, excluding archived tasks.
const existingTask = computed(() =>
  tasks.value.find(task =>
    task.id === String(route.params.id) &&
    !task.isArchived
  )
)

const form = reactive({
  name: '',
  categoryId: '',
  dueDate: '',
  description: '',
  isRecurring: false,
  recurrenceInterval: 1,
  recurrenceUnit: 'months'
})

// Retrieve category choices from the backend and handle loading errors.
async function loadCategories() {
  categoriesLoading.value = true
  categoriesError.value = ''

  try {
    const data = await apiRequest('categories.php')

    if (!Array.isArray(data)) {
      throw new Error('Invalid categories response.')
    }

    categories.value = data

    return true

  } catch (err) {
    categoriesError.value =
      err.message || 'Unable to load categories.'

    return false

  } finally {
    categoriesLoading.value = false
  }
}

// Load categories and, when editing, the latest task records.
async function initializeForm() {
  const currentVersion = ++formVersion

  pageLoading.value = true
  formReady.value = false
  error.value = ''

  try {
    const results = await Promise.all([
      loadCategories(),
      isEditing.value
        ? loadData()
        : Promise.resolve(true)
    ])

    // Ignore results from a previous form load.
    if (currentVersion !== formVersion) {
      return
    }

    if (!results[0]) {
      error.value = categoriesError.value
      return
    }

    if (!results[1]) {
      error.value =
        apiError.value || 'Unable to retrieve task.'

      return
    }

    const task = isEditing.value
      ? existingTask.value
      : null

    if (isEditing.value && !task) {
      error.value = 'Maintenance task not found.'
      return
    }

    // Fill the form with saved task details or defaults for a new task.
    Object.assign(form, {
      name: task?.name ?? '',
      categoryId: task?.categoryId ?? '',
      dueDate: task?.dueDate ?? '',
      description: task?.description ?? '',
      isRecurring: task?.isRecurring ?? false,
      recurrenceInterval: task?.recurrenceInterval ?? 1,
      recurrenceUnit: task?.recurrenceUnit ?? 'months'
    })

    formReady.value = true

  } finally {
    if (currentVersion === formVersion) {
      pageLoading.value = false
    }
  }
}

// Reload the form when the task ID changes, including the first visit.
watch(
  () => route.params.id,
  initializeForm,
  { immediate: true }
)

// Check form values before creating or updating a task.
async function saveTask() {
  error.value = ''

  if (saving.value || !formReady.value) {
    return
  }

  if (categoriesLoading.value || categoriesError.value) {
    error.value = 'Unable to load categories.'
    return
  }

  if (!form.name.trim()) {
    error.value = 'Please enter a task name.'
    return
  }

  if (form.name.trim().length > 150) {
    error.value =
      'Task name cannot exceed 150 characters.'

    return
  }

  if (
    !categories.value.some(category =>
      Number(category.category_id) ===
      Number(form.categoryId)
    )
  ) {
    error.value = 'Please select a valid category.'
    return
  }

  if (!form.dueDate) {
    error.value = 'Please select a due date.'
    return
  }

  // Validate the repeat interval and unit only for recurring tasks.
  if (form.isRecurring) {
    const interval = Number(form.recurrenceInterval)

    if (
      !Number.isInteger(interval) ||
      interval < 1 ||
      interval > 10000
    ) {
      error.value =
        'Please enter a valid repeat interval.'

      return
    }

    const allowedUnits = [
      'days',
      'weeks',
      'months',
      'years'
    ]

    if (!allowedUnits.includes(form.recurrenceUnit)) {
      error.value = 'Please select a valid repeat unit.'
      return
    }
  }

  // Prepare clean values for the maintenance API and omit repeat details for standard tasks.
  const taskData = {
    name: form.name.trim(),
    categoryId: Number(form.categoryId),
    dueDate: form.dueDate,
    description: form.description.trim(),
    isRecurring: form.isRecurring,

    recurrenceInterval: form.isRecurring
      ? Number(form.recurrenceInterval)
      : null,

    recurrenceUnit: form.isRecurring
      ? form.recurrenceUnit
      : null
  }

  // Choose between updating an existing task and creating a new one.
  let success

  if (isEditing.value) {
    if (!existingTask.value) {
      error.value = 'Maintenance task not found.'
      return
    }

    success = await updateTask(
      route.params.id,
      taskData
    )

  } else {
    success = await addTask(taskData)
  }

  if (!success) {
    error.value =
      apiError.value || 'Unable to save maintenance task.'

    return
  }

  // Return to the dashboard after a successful save.
  await router.push('/dashboard')
}
</script>

<template>
  <section class="task-page">
    <!-- Change the heading depending on whether the user is adding or editing. -->
    <div class="page-header">
      <h1>
        {{ isEditing ? 'Edit Maintenance Task' : 'Add Maintenance Task' }}
      </h1>

      <p>
        Enter the information for your maintenance task.
      </p>
    </div>

    <div v-if="error" class="error-message">
      {{ error }}
    </div>

    <div v-if="pageLoading" class="loading-message">
      Loading maintenance information...
    </div>

    <!-- Show the form only after the required information has loaded. -->
    <form
      v-else-if="formReady"
      class="task-form"
      @submit.prevent="saveTask"
    >
      <div class="form-group">
        <label for="taskName">Task Name</label>

        <input
          id="taskName"
          v-model="form.name"
          type="text"
          maxlength="150"
          placeholder="Enter maintenance task name"
          :disabled="saving"
          required
        />
      </div>

      <div class="form-group">
        <label for="category">Category</label>

        <select
          id="category"
          v-model="form.categoryId"
          :disabled="saving || categoriesLoading"
          required
        >
          <option disabled value="">
            Select a category
          </option>

          <option
            v-for="category in categories"
            :key="category.category_id"
            :value="Number(category.category_id)"
          >
            {{ category.category_name }}
          </option>
        </select>
      </div>

      <div class="form-group">
        <label for="dueDate">Due Date</label>

        <input
          id="dueDate"
          v-model="form.dueDate"
          type="date"
          :disabled="saving"
          required
        />
      </div>

      <div class="form-group">
        <label for="description">Description</label>

        <textarea
          id="description"
          v-model="form.description"
          rows="4"
          placeholder="Enter additional information"
          :disabled="saving"
        ></textarea>
      </div>

      <!-- Allow the user to enable recurrence and choose how often the task repeats. -->
      <div class="recurring-section">
        <label class="checkbox-label">
          <input
            v-model="form.isRecurring"
            type="checkbox"
            :disabled="saving"
          />

          Recurring Maintenance Task
        </label>

        <div
          v-if="form.isRecurring"
          class="recurring-options"
        >
          <div class="recurring-inputs">
          <div class="form-group">
            <label for="recurrenceInterval">
              Repeat Every
            </label>

            <input
              id="recurrenceInterval"
              v-model.number="form.recurrenceInterval"
              type="number"
              min="1"
              max="10000"
              step="1"
              :disabled="saving"
              required
            />
          </div>

          <div class="form-group">
            <label for="recurrenceUnit">
              Repeat Unit
            </label>

            <select
              id="recurrenceUnit"
              v-model="form.recurrenceUnit"
              :disabled="saving"
            >
              <option value="days">Days</option>
              <option value="weeks">Weeks</option>
              <option value="months">Months</option>
              <option value="years">Years</option>
            </select>
          </div>
          </div>
        </div>
      </div>

      <!-- Provide cancel and save actions. -->
      <div class="form-actions">
        <RouterLink
          to="/dashboard"
          class="cancel-button"
        >
          Cancel
        </RouterLink>

        <button
          type="submit"
          class="save-button"
          :disabled="saving"
        >
          {{
            saving
              ? 'Saving...'
              : isEditing
                ? 'Save Changes'
                : 'Add Task'
          }}
        </button>
      </div>
    </form>

    <!-- Allow retrying a failed form load or returning to the dashboard. -->
    <div v-else>
      <button
        type="button"
        class="save-button"
        @click="initializeForm"
      >
        Retry
      </button>

      <RouterLink
        to="/dashboard"
        class="cancel-button"
      >
        Return to Dashboard
      </RouterLink>
    </div>
  </section>
</template>

<style scoped>
.task-page {
  max-width: 750px;
  margin: 0 auto;
}

.page-header {
  margin-bottom: 24px;
}

.page-header h1 {
  margin-bottom: 8px;
}

/* Style the container around the task form. */
.task-form {
  background: white;
  padding: 30px;
  border: 1px solid var(--border);
  border-radius: 10px;
}

/* Space the form fields and labels. */
.form-group {
  margin-bottom: 22px;
}

.form-group label,
.recurring-options label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea,
.recurring-inputs input,
.recurring-inputs select {
  width: 100%;
  padding: 12px;
  border: 1px solid var(--input-border);
  border-radius: 8px;
  background: white;
}

.form-group textarea {
  resize: vertical;
}

/* Group the settings for tasks that repeat. */
.recurring-section {
  padding: 20px;
  background: var(--surface-muted);
  border-radius: 8px;
  margin-bottom: 28px;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
}

.recurring-options {
  margin-top: 20px;
}

/* Arrange the repeat interval and unit fields. */
.recurring-inputs {
  display: grid;
  grid-template-columns: 130px 1fr;
  gap: 12px;
  align-items: start;
}

.recurring-inputs label {
  font-size: 14px;
  white-space: nowrap;
}

.recurring-inputs input,
.recurring-inputs select {
  font-size: 14px;
  height: 44px;
  box-sizing: border-box;
}

/* Arrange the save and cancel controls. */
.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.cancel-button,
.save-button {
  padding: 12px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  cursor: pointer;
}

.cancel-button {
  background: var(--border);
  color: var(--secondary-text);
}

.save-button {
  border: none;
  background: var(--primary);
  color: white;
}

.save-button:hover {
  background: var(--primary-hover);
}

/* Highlight errors so users can easily notice them. */
.error-message {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px;
  border-radius: 8px;
  margin-bottom: 20px;
}

/* Adjust the layout for smaller screens. */
@media (max-width: 600px) {
  .task-form {
    padding: 20px;
  }

  .recurring-inputs {
    grid-template-columns: 1fr;
  }
}

.task-form { border-radius: var(--radius); box-shadow: var(--shadow); } .form-group label { font-size: 14px; color: var(--secondary-text); } .recurring-section { border: 1px solid var(--border); } .checkbox-label input { accent-color: var(--primary); width: 18px; height: 18px; } .recurring-inputs .form-group { margin-bottom: 0; } .cancel-button { background: var(--surface-muted); border: 1px solid var(--border); } .cancel-button:hover { background: var(--border); } .form-actions { flex-wrap: wrap; }

/* Adjust the layout for smaller screens. */
@media (max-width: 767px) {
  .task-form { padding: 16px; }
  .recurring-section { padding: 14px; }
  .recurring-inputs { grid-template-columns: minmax(0, 1fr); }
  .recurring-inputs label { white-space: normal; }
  .recurring-inputs input, .recurring-inputs select { font-size: 16px; }
  .checkbox-label { min-height: 44px; }
  .checkbox-label input { flex-shrink: 0; }
  .form-actions > * { flex: 1 1 120px; text-align: center; min-height: 44px; }
}
</style>
