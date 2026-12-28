<template>
  <footer class="footer-nav">
    <div class="container">
      <div class="footer-brand">
        <h3>The Super Ninety Four</h3>
        <p>Invitation-only marketplace for hospitality companies, private membership club operators, and holding companies that own turnkey commercial real estate assets.</p>
      </div>
      <nav class="nav-links">
        <a href="/">Home</a>
        <a href="/for-buyers">For Buyers</a>
        <a href="/for-sellers">For Sellers</a>
        <a href="/services">Services</a>
        <a href="/commission">20% Commission</a>
        <a href="/request-invite" class="btn-invite">Request Invite</a>
      </nav>
      <div class="footer-copy">
        &copy; <span id="year"></span> The Super Ninety Four Marketplace. Invitation only.
      </div>
    </div>
  </footer>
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
.footer-nav {
  background: #0F172A;
  color: #FFFFFF;
  margin-top: auto;
  padding: 3rem 0;
}

.footer-nav .container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 2rem;
  align-items: center;
  text-align: center;
}

@media (min-width: 768px) {
  .footer-nav .container {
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

.nav-links {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

@media (min-width: 768px) {
  .nav-links {
    flex-direction: row;
  }
}

.nav-links a {
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  font-size: 0.9375rem;
}

.nav-links a:hover {
  color: #FFFFFF;
  text-decoration: underline;
}

.nav-links a.btn-invite {
  color: #D4AF37 !important;
  font-weight: 600;
}

.footer-copy {
  margin-top: 1.5rem;
  font-size: 0.875rem;
  opacity: 0.6;
}
</style>
