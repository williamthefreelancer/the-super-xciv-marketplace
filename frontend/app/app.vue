<template>
  <div class="marketplace-app">
    <NuxtLayout>
      <NuxtPage />
    </NuxtLayout>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  const yearEl = document.getElementById('year')
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear()
  }
})
</script>

<style scoped>
.marketplace-app {
  font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  color: #0F172A;
}

.marketplace-header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(8px);
  border-bottom: 1px solid #E2E8F0;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.marketplace-header .container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.5rem;
}

.logo {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1.25rem;
  font-weight: 700;
  text-decoration: none;
  color: #0F172A;
}

.marketplace-nav {
  display: flex;
  gap: 1.5rem;
  align-items: center;
}

.marketplace-nav a {
  color: #0F172A;
  font-weight: 600;
  text-decoration: none;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  transition: all 0.2s ease;
}

.marketplace-nav a:hover {
  background: #F1F5F9;
}

.btn-invite {
  background: #D4AF37 !important;
  color: #0F172A !important;
}

.btn-invite:hover {
  background: #B89B2F !important;
  color: #0F172A !important;
}

.marketplace-footer {
  background: #0F172A;
  color: #FFFFFF;
  margin-top: auto;
  padding: 3rem 0;
}

.marketplace-footer .container {
  display: flex;
  flex-direction: column;
  gap: 2rem;
  align-items: center;
  text-align: center;
}

@media (min-width: 768px) {
  .marketplace-footer .container {
    flex-direction: row;
    justify-content: space-between;
    text-align: left;
  }
}

.footer-brand h3 {
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0 0 0.5rem;
}

.footer-brand p {
  opacity: 0.7;
  font-size: 0.9375rem;
  margin: 0;
  max-width: 400px;
}

.footer-nav {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

@media (min-width: 768px) {
  .footer-nav {
    flex-direction: row;
  }
}

.footer-nav a {
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  font-size: 0.9375rem;
}

.footer-nav a.btn-invite {
  color: #D4AF37 !important;
  font-weight: 600;
}

.footer-copy {
  margin-top: 1.5rem;
  font-size: 0.875rem;
  opacity: 0.6;
}
</style>
