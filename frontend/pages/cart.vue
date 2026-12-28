<template>
  <div class="cart-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Shopping Cart</span>
        <h1>Your Cart</h1>
        <p class="subtitle">Review your selected items before checkout.</p>
      </div>
    </section>

    <section class="cart-section">
      <div class="container">
        <div class="cart-layout">
          <div class="cart-items">
            <table class="cart-table" v-if="cartItems.length">
              <thead>
                <tr>
                  <th>Item</th>
                  <th class="text-right">Price</th>
                  <th class="text-center">Qty</th>
                  <th class="text-right">Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in cartItems" :key="item.id" class="cart-row">
                  <td class="cart-item-info">
                    <h3>{{ item.title }}</h3>
                    <p class="cart-item-meta">{{ item.sku }}</p>
                  </td>
                  <td class="text-right">{{ item.price }}</td>
                  <td class="text-center">
                    <input type="number" v-model="item.qty" min="1" class="qty-input" />
                  </td>
                  <td class="text-right">{{ item.total }}</td>
                  <td>
                    <button class="btn-remove" @click="removeItem(item.id)">Remove</button>
                  </td>
                </tr>
              </tbody>
            </table>
            <div v-else class="empty-cart">
              <p>Your cart is empty.</p>
              <a href="/marketplace" class="btn-primary">Browse Marketplace</a>
            </div>
          </div>

          <div class="cart-summary" v-if="cartItems.length">
            <h2>Order Summary</h2>
            <div class="summary-row">
              <span>Subtotal</span>
              <span class="text-right">{{ subtotal }}</span>
            </div>
            <div class="summary-row">
              <span>Shipping</span>
              <span class="text-right">{{ shipping }}</span>
            </div>
            <div class="summary-row total">
              <span>Total</span>
              <span class="text-right">{{ grandTotal }}</span>
            </div>
            <a href="/checkout" class="btn-primary btn-block">Proceed to Checkout</a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const cartItems = ref([
  { id: 1, title: 'Turnkey Hospitality Venue', sku: 'THV-001', price: '$450,000', qty: 1, total: '$450,000' },
  { id: 2, title: 'Hospitality Consulting', sku: 'HC-002', price: '$1,500', qty: 1, total: '$1,500' }
])

const subtotal = computed(() => {
  return '$451,500'
})

const shipping = computed(() => '$0.00')

const grandTotal = computed(() => '$451,500')

const removeItem = (id) => {
  cartItems.value = cartItems.value.filter(i => i.id !== id)
}
</script>

<style scoped>
.cart-page {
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

.cart-section {
  padding: 4rem 0;
  background: #F8FAFC;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.cart-layout {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 2rem;
  align-items: start;
}

.cart-items {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 2rem;
}

.cart-table {
  width: 100%;
  border-collapse: collapse;
}

.cart-table th,
.cart-table td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid #E2E8F0;
}

.cart-table th {
  background: #F8FAFC;
  font-weight: 700;
  color: #0F172A;
  font-size: 0.875rem;
  text-transform: uppercase;
}

.text-right {
  text-align: right;
}

.text-center {
  text-align: center;
}

.cart-item-info h3 {
  font-size: 1rem;
  font-weight: 700;
  margin: 0 0 0.25rem;
  color: #0F172A;
}

.cart-item-meta {
  font-size: 0.875rem;
  color: #64748B;
  margin: 0;
}

.qty-input {
  width: 60px;
  padding: 0.5rem;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  font-size: 0.9375rem;
}

.btn-remove {
  background: none;
  border: none;
  color: #DC2626;
  font-weight: 600;
  cursor: pointer;
  font-size: 0.875rem;
}

.btn-remove:hover {
  text-decoration: underline;
}

.empty-cart {
  text-align: center;
  padding: 3rem;
  color: #64748B;
}

.cart-summary {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 2rem;
  position: sticky;
  top: 1rem;
}

.cart-summary h2 {
  font-size: 1.25rem;
  font-weight: 700;
  margin: 0 0 1.5rem;
  color: #0F172A;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.75rem;
  color: #334155;
}

.summary-row.total {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #E2E8F0;
  font-weight: 700;
  color: #0F172A;
  font-size: 1.125rem;
}

.btn-block {
  width: 100%;
  margin-top: 1rem;
}

@media (max-width: 768px) {
  .cart-layout {
    grid-template-columns: 1fr;
  }

  .cart-summary {
    position: static;
  }
}
</style>
