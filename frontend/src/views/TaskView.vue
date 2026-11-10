<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useTasks } from '../composables/useTasks'

const route = useRoute()
const router = useRouter()

const { tasks, addTask, updateTask } = useTasks()

const error = ref('')

const categories = ref([])
const categoriesLoading = ref(true)
const categoriesError = ref('')

async function loadCategories() {
  categoriesLoading.value = true
  categoriesError.value = ''

  try {
    const response = await fetch('/api/categories.php')

    if (!response.ok) {
      throw new Error('Failed to load categories.')
    }

    const data = await response.json()

    if (!Array.isArray(data)) {
      throw new Error('Invalid categories response.')
    }

    categories.value = data
  } catch (err) {
    console.error('Error loading categories:', err)
    categoriesError.value =
      'Unable to load categories. Please try again.'
  } finally {
    categoriesLoading.value = false
  }
}

onMounted(loadCategories)

const isEditing = computed(() => Boolean(route.params.id))

const existingTask = computed(() =>
  tasks.value.find(task =>
    task.id === route.params.id && !task.isArchived
  )
)

const form = reactive({
  name: '',
  category: '',
  dueDate: '',
  description: '',
  isRecurring: false,
  recurrenceInterval: 1,
  recurrenceUnit: 'months'
})

function loadForm() {
  error.value = ''

  const task = existingTask.value

  if (isEditing.value && !task) {
    error.value = 'Task not found.'
    return
  }

  Object.assign(form, {
    name: task?.name ?? '',
    category: task?.category ?? '',
    dueDate: task?.dueDate ?? '',
    description: task?.description ?? '',
    isRecurring: task?.isRecurring ?? false,
    recurrenceInterval: task?.recurrenceInterval ?? 1,
    recurrenceUnit: task?.recurrenceUnit ?? 'months'
  })
}

watch(
  () => route.params.id,
  loadForm,
  { immediate: true }
)

function saveTask() {
  error.value = ''
  
  if (categoriesLoading.value || categoriesError.value) {
    error.value = 'Please wait for the categories to load.'
    return
  }

  if (
    !categories.value.some(
      category => category.category_name === form.category
    )
  ) {
    error.value = 'Please select a valid category.'
    return
  }

  if (isEditing.value && !existingTask.value) {
    error.value = 'Task not found.'
    return
  }

  if (!form.name.trim()) {
    error.value = 'Please enter a task name.'
    return
  }

  if (!form.category) {
    error.value = 'Please select a category.'
    return
  }

  if (!form.dueDate) {
    error.value = 'Please select a due date.'
    return
  }

  if (
    form.isRecurring &&
    (!Number.isInteger(Number(form.recurrenceInterval)) ||
      Number(form.recurrenceInterval) < 1)
  ) {
    error.value = 'Please enter a valid repeat interval.'
    return
  }

  const taskData = {
    name: form.name.trim(),
    category: form.category,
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

  if (isEditing.value) {
    const success = updateTask(route.params.id, taskData)

    if (!success) {
      error.value = 'Unable to update this task.'
      return
    }
  } else {
    addTask(taskData)
  }

  router.push('/dashboard')
}
</script>

<template>
  <div class="task-page">
    <div class="page-header">  
      <h1>
        {{ isEditing ? 'Edit Maintenance Task' : 'Add Maintenance Task' }}
      </h1>
      <p>
        {{
          isEditing
            ? 'Update the details of your maintenance task.'
            : 'Create a new task to keep track of your home maintenance.'
        }}
      </p>
    </div>

    <div v-if="error" class="error-message" role="alert">
        {{ error }}
    </div>

    <form
      v-if="!isEditing || existingTask"
      class="task-form"
      @submit.prevent="saveTask"
    >
      <div class="form-group">
        <label for="task-name">Task Name *</label>
        <input
          id="task-name"
          v-model="form.name"
          type="text"
          placeholder="Example: Replace HVAC Filter"
          maxlength="150"
          required
        />
      </div>

      <div class="form-group">
        <label for="category">Category *</label>
        <select
          id="category"
          v-model="form.category"
          :disabled="categoriesLoading || !!categoriesError"
          required
        >
          <option value="">
            {{
              categoriesLoading
                ? 'Loading categories...'
                : 'Select a category'
            }}
          </option>

          <option
            v-for="category in categories"
            :key="category.category_id"
            :value="category.category_name"
          >
            {{ category.category_name }}
          </option>
        </select>

        <p v-if="categoriesError" class="error-message">
          {{ categoriesError }}
        </p>
      </div>

      <div class="form-group">
        <label for="due-date">Due Date *</label>
        <input
          id="due-date"
          v-model="form.dueDate"
          type="date"
          required
        />
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          v-model="form.description"
          rows="4"
          placeholder="Add any additional details..."
        ></textarea>
      </div>

      <div class="recurring-section">
        <label class="checkbox-label">
          <input
            v-model="form.isRecurring"
            type="checkbox"
          />
          This is a recurring maintenance task
        </label>

        <div v-if="form.isRecurring" class="recurring-options">
          <label for="interval">Repeat Every</label>

          <div class="recurring-inputs">
            <input
              id="interval"
              v-model.number="form.recurrenceInterval"
              type="number"
              min="1"
              step="1"
              required
            />

            <select v-model="form.recurrenceUnit">
              <option value="days">Days</option>
              <option value="weeks">Weeks</option>
              <option value="months">Months</option>
              <option value="years">Years</option>
            </select>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <RouterLink to="/dashboard" class="cancel-button">
          Cancel
        </RouterLink>

        <button type="submit" class="save-button">
          {{ isEditing ? 'Save Changes' : 'Save Task' }}
        </button>
      </div>
    </form>
  </div>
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

.task-form {
  background: white;
  padding: 30px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
}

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
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: white;
}

.form-group textarea {
  resize: vertical;
}

.recurring-section {
  padding: 20px;
  background: #f9fafb;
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

.recurring-inputs {
  display: grid;
  grid-template-columns: 100px 1fr;
  gap: 12px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.cancel-button,
.save-button {
  padding: 12px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  cursor: pointer;
}

.cancel-button {
  background: #e5e7eb;
  color: #374151;
}

.save-button {
  border: none;
  background: #2563eb;
  color: white;
}

.save-button:hover {
  background: #1d4ed8;
}

.error-message {
  background: #fee2e2;
  color: #991b1b;
  padding: 12px;
  border-radius: 6px;
  margin-bottom: 20px;
}

@media (max-width: 600px) {
  .task-form {
    padding: 20px;
  }

  .recurring-inputs {
    grid-template-columns: 1fr;
  }
}
</style>
