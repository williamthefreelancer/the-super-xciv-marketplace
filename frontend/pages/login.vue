<template>
  <div class="login-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Log In</span>
        <h1>Sign in to your account</h1>
        <p class="subtitle">Access your marketplace dashboard, listings, and orders.</p>
      </div>
    </section>

    <section class="login-section">
      <div class="container">
        <div class="login-card">
          <form class="login-form" @submit.prevent="submitForm">
            <div class="form-group">
              <label for="username" class="form-label">Email or Username</label>
              <input type="text" id="username" name="username" class="form-input" required placeholder="you@example.com" v-model="form.username" />
            </div>
            <div class="form-group">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-input" required placeholder="••••••••" v-model="form.password" />
            </div>
            <button type="submit" class="btn-primary btn-block" :disabled="submitting">{{ submitting ? 'Signing in...' : 'Sign In' }}</button>
            <p class="login-help" v-if="errorMessage" role="alert">{{ errorMessage }}</p>
          </form>
          <p class="login-help">Don't have an invite? <a href="/request-invite">Request an invitation</a>.</p>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({ username: '', password: '' })
const submitting = ref(false)
const errorMessage = ref('')

const submitForm = async () => {
  submitting.value = true
  errorMessage.value = ''

  try {
    const res = await fetch('/wp-login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        log: form.value.username,
        pwd: form.value.password,
        wp_submit: 'Log In'
      })
    })

    if (res.ok && res.url.includes('/wp-admin/')) {
      window.location.href = '/my-account'
    } else {
      errorMessage.value = 'Invalid email or password. Please try again.'
    }
  } catch (e) {
    errorMessage.value = 'Something went wrong. Please try again.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.login-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.hero {
  min-height: 40vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  position: relative;
  overflow: hidden;
}

.hero::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background-image: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 60%);
  pointer-events: none;
}

.hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
  max-width: 800px;
  margin: 0 auto;
}

.badge {
  display: inline-block;
  background: rgba(212, 175, 55, 0.2);
  border: 1px solid rgba(212, 175, 55, 0.4);
  color: #D4AF37;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 1.5rem;
}

.hero h1 {
  font-size: 3rem;
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 1.5rem;
  letter-spacing: -0.03em;
}

.subtitle {
  font-size: 1.25rem;
  opacity: 0.9;
  max-width: 600px;
  margin: 0 auto 2.5rem;
  line-height: 1.6;
}

.login-section {
  padding: 4rem 0;
  background: #FFFFFF;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.login-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 1rem;
  padding: 3rem 2rem;
  max-width: 480px;
  margin: 0 auto;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-label {
  font-size: 0.9375rem;
  font-weight: 600;
  color: #0F172A;
}

.form-input {
  padding: 0.75rem 1rem;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: inherit;
  background: #FFFFFF;
  color: #0F172A;
}

.form-input:focus {
  outline: none;
  border-color: #D4AF37;
  box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
}

.btn-primary {
  background: #D4AF37;
  color: #0F172A;
  border: none;
  padding: 1rem 2rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s ease;
}

.btn-primary:hover:not(:disabled) {
  background: #B89B2F;
  transform: translateY(-2px);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-block {
  width: 100%;
}

.login-help {
  font-size: 0.9375rem;
  color: #64748B;
  text-align: center;
  margin-top: 1rem;
}

.login-help a {
  color: #D4AF37;
  text-decoration: none;
  font-weight: 600;
}

.login-help a:hover {
  text-decoration: underline;
}

.error-message {
  color: #DC2626;
  font-size: 0.875rem;
  margin-top: 0.5rem;
}
</style>
