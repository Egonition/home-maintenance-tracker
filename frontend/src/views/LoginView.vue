<script setup>
// Provide login and account registration using the shared authentication service.
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../composables/useAuth'

const router = useRouter()
const { login, register } = useAuth()

// Track the selected form mode, request progress and feedback.
const isRegistering = ref(false)
const loading = ref(false)
const error = ref('')
const success = ref('')

// Store the information entered in the form.
const form = reactive({
  firstName: '',
  lastName: '',
  email: '',
  password: '',
  confirmPassword: ''
})

// Clear passwords and feedback when switching between forms.
function switchMode(registerMode) {
  isRegistering.value = registerMode
  error.value = ''
  success.value = ''
  form.password = ''
  form.confirmPassword = ''
}

// Validate the form before sending a login or registration request.
async function submitForm() {
  error.value = ''
  success.value = ''

  if (!form.email.trim() || !form.password) {
    error.value = 'Please enter your email and password.'
    return
  }

  // Check additional required fields when creating an account.
  if (isRegistering.value) {
    if (!form.firstName.trim() || !form.lastName.trim()) {
      error.value = 'Please enter your first and last name.'
      return
    }

    if (form.password.length < 8) {
      error.value = 'Password must be at least 8 characters.'
      return
    }

    if (form.password !== form.confirmPassword) {
      error.value = 'Passwords do not match.'
      return
    }
  }

  // Disable form actions while the request is running.
  loading.value = true

  try {
    if (isRegistering.value) {
      // Send account details using the field names expected by the backend.
      await register({
        first_name: form.firstName.trim(),
        last_name: form.lastName.trim(),
        email: form.email.trim(),
        password: form.password
      })

      // Return to login after successful registration.
      switchMode(false)
      success.value = 'Account created successfully! You can now log in.'
    } else {
      // Start a session and navigate to the dashboard.
      await login(form.email.trim(), form.password)
      await router.replace('/dashboard')
    }
  } catch (err) {
    error.value = err.message || 'Something went wrong.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-page">
    <div class="auth-heading">
      <h1>Home Maintenance Tracker</h1>
      <p>Keep your home maintenance organized.</p>
    </div>

    <div class="auth-card">
      <!-- Switch between login and account registration. -->
      <div class="auth-tabs">
        <button
          type="button"
          :class="{ active: !isRegistering }"
          :disabled="loading"
          @click="switchMode(false)"
        >
          Login
        </button>

        <button
          type="button"
          :class="{ active: isRegistering }"
          :disabled="loading"
          @click="switchMode(true)"
        >
          Create Account
        </button>
      </div>

      <h2>
        {{ isRegistering ? 'Create an Account' : 'Welcome Back' }}
      </h2>

      <div v-if="error" class="error-message" role="alert">
        {{ error }}
      </div>

      <div v-if="success" class="success-message" role="status">
        {{ success }}
      </div>

      <!-- Submit the form without reloading the page. -->
      <form @submit.prevent="submitForm">
        <!-- Show name fields and password confirmation only during registration. -->
        <div v-if="isRegistering" class="form-group">
          <label for="firstName">First Name</label>
          <input
            id="firstName"
            v-model="form.firstName"
            type="text"
            placeholder="Enter your first name"
            autocomplete="given-name"
            maxlength="50"
            required
          />
        </div>

        <div v-if="isRegistering" class="form-group">
          <label for="lastName">Last Name</label>
          <input
            id="lastName"
            v-model="form.lastName"
            type="text"
            placeholder="Enter your last name"
            autocomplete="family-name"
            maxlength="50"
            required
          />
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            placeholder="Enter your email"
            autocomplete="email"
            maxlength="255"
            required
          />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            placeholder="Enter your password"
            :autocomplete="
              isRegistering ? 'new-password' : 'current-password'
            "
            required
          />
        </div>

        <div v-if="isRegistering" class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <input
            id="confirmPassword"
            v-model="form.confirmPassword"
            type="password"
            placeholder="Confirm your password"
            autocomplete="new-password"
            required
          />
        </div>

        <button
          type="submit"
          class="submit-button"
          :disabled="loading"
        >
          {{
            loading
              ? 'Please wait...'
              : isRegistering
                ? 'Create Account'
                : 'Login'
          }}
        </button>
      </form>

      <!-- Offer another way to switch between the two forms. -->
      <p class="switch-mode">
        {{
          isRegistering
            ? 'Already have an account?'
            : "Don't have an account?"
        }}

        <button
          type="button"
          :disabled="loading"
          @click="switchMode(!isRegistering)"
        >
          {{ isRegistering ? 'Login' : 'Create one' }}
        </button>
      </p>
    </div>
  </div>
</template>

<style scoped>
/* Center the login and registration area and limit its width. */
.auth-page {
  max-width: 440px;
  margin: 40px auto;
  padding: 0 16px;
}

.auth-heading {
  text-align: center;
  margin-bottom: 28px;
}

.auth-heading h1 {
  font-size: 28px;
  color: var(--text);
  margin-bottom: 10px;
}

.auth-heading p {
  color: var(--muted);
}

/* Style the card containing the authentication form. */
.auth-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 28px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

/* Arrange the login and registration tabs. */
.auth-tabs {
  display: flex;
  background: var(--surface-muted);
  border-radius: 8px;
  padding: 4px;
  margin-bottom: 24px;
}

.auth-tabs button {
  flex: 1;
  padding: 10px;
  border: none;
  border-radius: 8px;
  background: transparent;
  color: var(--muted);
  cursor: pointer;
}

.auth-tabs button.active {
  background: white;
  color: var(--primary);
  font-weight: bold;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.auth-card h2 {
  margin-bottom: 24px;
  color: var(--text);
  font-size: 22px;
}

/* Space the form fields and labels. */
.form-group {
  margin-bottom: 18px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: var(--secondary-text);
  font-size: 14px;
  font-weight: bold;
}

.form-group input {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  border: 1px solid var(--input-border);
  border-radius: 8px;
  font-size: 14px;
}

.form-group input:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.submit-button {
  width: 100%;
  padding: 12px;
  margin-top: 8px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  font-weight: bold;
  cursor: pointer;
}

.submit-button:hover {
  background: var(--primary-hover);
}

/* Make unavailable buttons look inactive. */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.switch-mode {
  margin-top: 24px;
  text-align: center;
  font-size: 14px;
  color: var(--muted);
}

.switch-mode button {
  border: none;
  background: transparent;
  color: var(--primary);
  font-weight: bold;
  cursor: pointer;
}

.error-message,
.success-message {
  padding: 12px;
  border-radius: 8px;
  margin-bottom: 18px;
  font-size: 14px;
}

/* Highlight errors so users can easily notice them. */
.error-message {
  background: #fee2e2;
  color: #991b1b;
}

.success-message {
  background: #dcfce7;
  color: #166534;
}

.auth-page { max-width: 480px; } .auth-card { border-radius: var(--radius); box-shadow: var(--shadow); padding: 32px; } .auth-card h2 { margin-top: 0; } .auth-tabs button.active { color: var(--primary); } .auth-heading h1 { letter-spacing: -.035em; } @media (max-width: 480px) { .auth-page { padding: 0; margin: 16px auto; } .auth-card { padding: 20px; } }

/* Adjust the layout for smaller screens. */
@media (max-width: 767px) {
  .auth-page { padding: 0; margin: 16px auto; }
  .auth-card { padding: 20px 16px; }
  .auth-heading h1 { font-size: 25px; }
  .form-group input { font-size: 16px; }
  .auth-tabs button, .submit-button, .switch-mode button { min-height: 44px; }
}
</style>