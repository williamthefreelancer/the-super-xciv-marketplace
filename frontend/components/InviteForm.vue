<template>
  <div class="invite-form-wrapper">
    <div class="invite-card">
      <h2>Apply for access</h2>
      <p>Complete the form below to request an invitation to The Super Ninety Four marketplace.</p>
      <form class="invite-form" @submit.prevent="submitForm">
        <div class="form-group">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" id="name" name="name" class="form-input" required placeholder="John Doe" v-model="form.name" />
        </div>
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-input" required placeholder="john@example.com" v-model="form.email" />
        </div>
        <div class="form-group">
          <label for="role" class="form-label">I am a</label>
          <select id="role" name="role" class="form-input" v-model="form.role">
            <option value="buyer">Buyer</option>
            <option value="seller">Seller</option>
            <option value="service-provider">Service Provider</option>
            <option value="investor">Investor</option>
          </select>
        </div>
        <div class="form-group">
          <label for="message" class="form-label">Tell us about yourself</label>
          <textarea id="message" name="message" class="form-textarea" rows="4" required placeholder="Describe your background and interest in the marketplace..." v-model="form.message"></textarea>
        </div>
        <button type="submit" class="btn-primary btn-block" :disabled="submitting">{{ submitting ? 'Submitting...' : 'Submit Application' }}</button>
        <p v-if="submitMessage" class="submit-message">{{ submitMessage }}</p>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  name: '',
  email: '',
  role: 'buyer',
  message: ''
})

const submitting = ref(false)
const submitMessage = ref('')

const submitForm = async () => {
  submitting.value = true
  submitMessage.value = ''

  try {
    // Placeholder: integrate with WordPress or backend API
    await new Promise((resolve) => setTimeout(resolve, 1000))
    submitMessage.value = 'Application submitted. We will review your request and follow up via email.'
    form.value = { name: '', email: '', role: 'buyer', message: '' }
  } catch (e) {
    submitMessage.value = 'Something went wrong. Please try again.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.invite-form-wrapper {
  display: flex;
  justify-content: center;
  padding: 2rem 0;
}

.invite-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 1rem;
  padding: 3rem 2rem;
  max-width: 600px;
  width: 100%;
}

.invite-card h2 {
  font-size: 2rem;
  font-weight: 700;
  margin: 0 0 0.5rem;
  text-align: center;
}

.invite-card p {
  font-size: 1rem;
  opacity: 0.7;
  text-align: center;
  margin-bottom: 2rem;
}

.invite-form {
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

.form-input, .form-textarea {
  padding: 0.75rem 1rem;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: inherit;
  background: #FFFFFF;
  color: #0F172A;
}

.form-input:focus, .form-textarea:focus {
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

.submit-message {
  margin-top: 1rem;
  font-size: 0.9375rem;
  color: #10B981;
  text-align: center;
}
</style>
