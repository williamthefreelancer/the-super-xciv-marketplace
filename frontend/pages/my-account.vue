<template>
  <div class="my-account-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">My Account</span>
        <h1>Account Dashboard</h1>
        <p class="subtitle">Manage your profile, listings, and orders.</p>
      </div>
    </section>

    <section class="account-section">
      <div class="container">
        <div class="account-layout">
          <aside class="account-sidebar">
            <nav class="account-nav">
              <a href="/my-account" :class="{ active: activeTab === 'dashboard' }">Dashboard</a>
              <a href="/my-account/orders" :class="{ active: activeTab === 'orders' }">Orders</a>
              <a href="/marketplace" :class="{ active: activeTab === 'listings' }">My Listings</a>
              <a href="/logout" @click.prevent="logout">Log Out</a>
            </nav>
          </aside>

          <main class="account-content">
            <template v-if="activeTab === 'dashboard'">
              <h2>Dashboard</h2>
              <p>Welcome back, {{ userName }}.</p>
              <div class="dashboard-stats">
                <div class="stat-card">
                  <h3>{{ listingsCount }}</h3>
                  <p>Listings</p>
                </div>
                <div class="stat-card">
                  <h3>{{ ordersCount }}</h3>
                  <p>Orders</p>
                </div>
              </div>
            </template>

            <template v-else-if="activeTab === 'orders'">
              <h2>Orders</h2>
              <p>Your order history.</p>
              <div v-if="orders.length === 0" class="empty-state">No orders yet.</div>
              <table v-else class="orders-table">
                <thead>
                  <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="order in orders" :key="order.id">
                    <td>#{{ order.id }}</td>
                    <td>{{ order.date }}</td>
                    <td>{{ order.status }}</td>
                    <td>{{ order.total }}</td>
                  </tr>
                </tbody>
              </table>
            </template>

            <template v-else-if="activeTab === 'listings'">
              <h2>My Listings</h2>
              <p>Manage your marketplace listings.</p>
              <div v-if="listings.length === 0" class="empty-state">No listings yet.</div>
              <div v-else class="listings-grid">
                <article v-for="listing in listings" :key="listing.id" class="listing-card">
                  <h3>{{ listing.title }}</h3>
                  <p>{{ listing.excerpt }}</p>
                  <a :href="`/marketplace/${listing.slug}`" class="btn-primary">View</a>
                </article>
              </div>
            </template>
          </main>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const activeTab = ref('dashboard')
const userName = ref('Account')
const listingsCount = ref(0)
const ordersCount = ref(0)
const orders = ref([])
const listings = ref([])

const logout = async () => {
  try {
    await fetch('/wp-login.php?action=logout', { method: 'POST' })
    window.location.href = '/'
  } catch (e) {
    window.location.href = '/'
  }
}

onMounted(() => {
  userName.value = localStorage.getItem('snf_user_name') || 'Account'
  // Placeholder data; replace with GraphQL calls
  listingsCount.value = 0
  ordersCount.value = 0
})
</script>

<style scoped>
.my-account-page {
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

.account-section {
  padding: 4rem 0;
  background: #F8FAFC;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.account-layout {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 2rem;
  align-items: start;
}

.account-sidebar {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.account-nav a {
  display: block;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  color: #334155;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.2s ease;
}

.account-nav a:hover {
  background: #E2E8F0;
  color: #0F172A;
}

.account-nav a.active {
  background: #D4AF37;
  color: #0F172A;
}

.account-content h2 {
  font-size: 1.75rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: #0F172A;
}

.account-content p {
  color: #64748B;
  margin-bottom: 1.5rem;
}

.dashboard-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.stat-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 1.5rem;
  text-align: center;
}

.stat-card h3 {
  font-size: 2rem;
  font-weight: 800;
  color: #0F172A;
  margin: 0 0 0.25rem;
}

.stat-card p {
  color: #64748B;
  margin: 0;
  font-size: 0.875rem;
}

.empty-state {
  color: #64748B;
  text-align: center;
  padding: 2rem;
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  overflow: hidden;
}

.orders-table th,
.orders-table td {
  padding: 1rem;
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

.orders-table td {
  color: #334155;
}

.listings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1.5rem;
}

.listing-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 1.5rem;
}

.listing-card h3 {
  font-size: 1.125rem;
  font-weight: 700;
  margin: 0 0 0.5rem;
  color: #0F172A;
}

.listing-card p {
  color: #64748B;
  font-size: 0.9375rem;
  margin-bottom: 1rem;
}

@media (max-width: 768px) {
  .account-layout {
    grid-template-columns: 1fr;
  }

  .account-sidebar {
    display: none;
  }
}
</style>
