<template>
  <div class="checkout-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Checkout</span>
        <h1>Complete Your Purchase</h1>
        <p class="subtitle">Enter your details to finalize your order.</p>
      </div>
    </section>

    <section class="checkout-section">
      <div class="container">
        <div class="checkout-layout">
          <form class="checkout-form" @submit.prevent="submitOrder">
            <div class="form-section">
              <h2>Billing Information</h2>
              <div class="form-grid">
                <div class="form-group">
                  <label for="first_name" class="form-label">First Name</label>
                  <input type="text" id="first_name" name="first_name" class="form-input" required v-model="form.first_name" />
                </div>
                <div class="form-group">
                  <label for="last_name" class="form-label">Last Name</label>
                  <input type="text" id="last_name" name="last_name" class="form-input" required v-model="form.last_name" />
                </div>
                <div class="form-group">
                  <label for="email" class="form-label">Email Address</label>
                  <input type="email" id="email" name="email" class="form-input" required v-model="form.email" />
                </div>
                <div class="form-group">
                  <label for="phone" class="form-label">Phone</label>
                  <input type="tel" id="phone" name="phone" class="form-input" v-model="form.phone" />
                </div>
                <div class="form-group full-width">
                  <label for="address" class="form-label">Address</label>
                  <input type="text" id="address" name="address" class="form-input" required v-model="form.address" />
                </div>
                <div class="form-group">
                  <label for="city" class="form-label">City</label>
                  <input type="text" id="city" name="city" class="form-input" required v-model="form.city" />
                </div>
                <div class="form-group">
                  <label for="state" class="form-label">State</label>
                  <input type="text" id="state" name="state" class="form-input" required v-model="form.state" />
                </div>
                <div class="form-group">
                  <label for="zip" class="form-label">ZIP / Postal Code</label>
                  <input type="text" id="zip" name="zip" class="form-input" required v-model="form.zip" />
                </div>
              </div>
            </div>

            <div class="form-section">
              <h2>Payment Method</h2>
              <div class="payment-options">
                <label class="payment-option">
                  <input type="radio" name="payment" value="credit" checked />
                  <span>Credit Card</span>
                </label>
                <label class="payment-option">
                  <input type="radio" name="payment" value="ach" />
                  <span>ACH Bank Transfer</span>
                </label>
              </div>
            </div>

            <button type="submit" class="btn-primary btn-block" :disabled="submitting">{{ submitting ? 'Processing...' : 'Place Order' }}</button>
          </form>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  state: '',
  zip: ''
})

const submitting = ref(false)

const submitOrder = async () => {
  submitting.value = true
  try {
    await new Promise((resolve) => setTimeout(resolve, 1500))
    window.location.href = '/my-account/orders'
  } catch (e) {
    alert('Order failed. Please try again.')
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.checkout-page {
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

.checkout-section {
  padding: 4rem 0;
  background: #F8FAFC;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.checkout-layout {
  max-width: 640px;
  margin: 0 auto;
}

.checkout-form {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 2.5rem;
}

.form-section {
  margin-bottom: 2rem;
}

.form-section:last-child {
  margin-bottom: 0;
}

.form-section h2 {
  font-size: 1.25rem;
  font-weight: 700;
  margin: 0 0 1.5rem;
  color: #0F172A;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-group.full-width {
  grid-column: 1 / -1;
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

.payment-options {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.payment-option {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1rem;
  color: #334155;
  cursor: pointer;
}

.payment-option input {
  width: 18px;
  height: 18px;
  accent-color: #D4AF37;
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
</style>
