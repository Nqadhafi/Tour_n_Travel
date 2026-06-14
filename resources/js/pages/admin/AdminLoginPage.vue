<template>
  <div class="admin-login-page">
    <div class="login-container">
      <div class="login-card">
        <div class="login-header">
          <div class="logo-circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg>
          </div>
          <h2>Admin Access</h2>
          <p>Sign in to manage Putra Tour Organizer</p>
        </div>

        <form @submit.prevent="handleLogin" class="login-form">
          <div v-if="errorMsg" class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ errorMsg }}
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <input 
              type="email" 
              v-model="form.email" 
              required 
              placeholder="admin@putratour.com"
              class="form-input"
              :disabled="loading"
            />
          </div>

          <div class="form-group">
            <label>Password</label>
            <input 
              type="password" 
              v-model="form.password" 
              required 
              placeholder="••••••••"
              class="form-input"
              :disabled="loading"
            />
          </div>

          <button type="submit" class="btn-login" :disabled="loading || !form.email || !form.password">
            <span v-if="loading" class="spinner"></span>
            <span v-else>Sign In</span>
          </button>
        </form>

        <div class="login-footer">
          <RouterLink to="/" class="back-link">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to Public Site
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth   = useAuthStore()

const loading = ref(false)
const errorMsg = ref('')

const form = reactive({
  email: '',
  password: ''
})

async function handleLogin() {
  loading.value = true
  errorMsg.value = ''
  
  try {
    await auth.login({
      email: form.email,
      password: form.password
    })
    
    // Check if user is actually admin
    if (auth.isAdmin) {
      router.push('/admin/dashboard')
    } else {
      errorMsg.value = 'Access denied. You do not have admin privileges.'
      auth.logout()
    }
  } catch (err) {
    if (err.response?.status === 422) {
      // Laravel validation errors
      const errors = err.response.data.errors
      errorMsg.value = Object.values(errors).flat()[0] || 'Invalid credentials'
    } else {
      errorMsg.value = 'A server error occurred. Please try again.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.admin-login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--theme-bg), var(--theme-bg-2));
  padding: 2rem;
}

.login-container {
  width: 100%;
  max-width: 420px;
}

.login-card {
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border-gold);
  border-radius: 24px;
  padding: 3rem 2.5rem;
  box-shadow: var(--theme-card-shadow);
  backdrop-filter: blur(10px);
}

.login-header {
  text-align: center;
  margin-bottom: 2.5rem;
}

.logo-circle {
  width: 64px;
  height: 64px;
  background: var(--theme-surface-active);
  border: 1px solid var(--theme-border-gold);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
  color: var(--color-gold);
}

.login-header h2 {
  font-family: 'Playfair Display', serif;
  font-size: 1.75rem;
  color: var(--theme-text);
  margin-bottom: 0.5rem;
}

.login-header p {
  color: var(--theme-text-muted);
  font-size: 0.9rem;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-group label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--theme-text-secondary);
}

.form-input {
  background: var(--theme-input-bg);
  border: 1px solid var(--theme-input-border);
  color: var(--theme-input-text);
  padding: 0.875rem 1rem;
  border-radius: 12px;
  font-size: 1rem;
  transition: all 0.2s;
}

.form-input:focus {
  outline: none;
  border-color: var(--color-gold);
  box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.15);
}

.form-input:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.alert-error {
  background: rgba(248, 113, 113, 0.15);
  border: 1px solid var(--color-error);
  color: var(--color-error);
  padding: 0.75rem 1rem;
  border-radius: 10px;
  font-size: 0.85rem;
  display: flex;
  align-items: flex-start;
  gap: 0.5rem;
  line-height: 1.4;
}

.alert-error svg {
  flex-shrink: 0;
  margin-top: 2px;
}

.btn-login {
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark);
  border: none;
  padding: 1rem;
  border-radius: 12px;
  font-weight: 700;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 0.5rem;
}

.btn-login:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(201, 168, 76, 0.3);
}

.btn-login:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.spinner {
  width: 20px;
  height: 20px;
  border: 2px solid rgba(27, 58, 110, 0.3);
  border-top-color: var(--color-navy-dark);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.login-footer {
  margin-top: 2.5rem;
  text-align: center;
  border-top: 1px solid var(--theme-border);
  padding-top: 1.5rem;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--theme-text-muted);
  text-decoration: none;
  font-size: 0.85rem;
  transition: color 0.2s;
}

.back-link:hover {
  color: var(--color-gold);
}
</style>
