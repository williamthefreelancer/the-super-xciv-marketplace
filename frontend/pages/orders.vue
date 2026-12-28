<template>
  <div class="orders-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Order History</span>
        <h1>My Orders</h1>
        <p class="subtitle">View your past and current orders.</p>
      </div>
    </section>

    <section class="orders-section">
      <div class="container">
        <div class="orders-card">
          <table class="orders-table" v-if="orders.length">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Status</th>
                <th class="text-right">Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="order in orders" :key="order.id" class="order-row">
                <td>#{{ order.id }}</td>
                <td>{{ order.date }}</td>
                <td>
                  <span class="status-badge" :class="`status-${order.status.toLowerCase()}`">{{ order.status }}</span>
                </td>
                <td class="text-right">{{ order.total }}</td>
                <td>
                  <a :href="`/orders/${order.id}`" class="btn-small">View</a>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-else class="empty-state">
            <p>No orders yet.</p>
            <a href="/marketplace" class="btn-primary">Browse Marketplace</a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
const orders = ref([
  { id: 1001, date: 'Dec 15, 2026', status: 'Completed', total: '$451,500' },
  { id: 1002, date: 'Dec 10, 2026', status: 'Processing', total: '$1,500' },
  { id: 1003, date: 'Dec 5, 2026', status: 'Completed', total: '$320,000' }
])
</script>

<style scoped>
.orders-page {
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

.orders-section {
  padding: 4rem 0;
  background: #F8FAFC;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.orders-card {
  max-width: 800px;
  margin: 0 auto;
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  overflow: hidden;
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
}

.orders-table th,
.orders-table td {
  padding: 1.25rem;
  text-align: left;
  border-bottom: 1px solid #E2E8F0;
}

.orders-table th {
  background: #F8FAFC;
  font-weight: 700;
  color: #0F172A;
  font-size: 0.875rem;
  text-transform: uppercase;
}

.text-right {
  text-align: right;
}

.status-badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-size: 0.8125rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.status-completed {
  background: #D1FAE5;
  color: #065F46;
}

.status-processing {
  background: #DBEAFE;
  color: #1D4ED8;
}

.status-pending {
  background: #FEF3C7;
  color: #92400E;
}

.btn-small {
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
  background: #D4AF37;
  color: #0F172A;
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
}

.btn-small:hover {
  background: #B89B2F;
}

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #64748B;
}

.btn-primary {
  background: #D4AF37;
  color: #0F172A;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s ease;
}

.btn-primary:hover {
  background: #B89B2F;
  transform: translateY(-2px);
}
</style>
