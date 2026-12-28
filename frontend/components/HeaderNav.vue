<template>
  <header class="header-nav">
    <div class="container">
      <nav class="nav-links">
        <a href="/" :class="{ active: isActive( '/' ) }">Home</a>
        <a href="/for-buyers" :class="{ active: isActive( '/for-buyers' ) }">For Buyers</a>
        <a href="/for-sellers" :class="{ active: isActive( '/for-sellers' ) }">For Sellers</a>
        <a href="/services" :class="{ active: isActive( '/services' ) }">Services</a>
        <a href="/commission" :class="{ active: isActive( '/commission' ) }">20% Commission</a>
        <a href="/request-invite" class="btn-invite" :class="{ active: isActive( '/request-invite' ) }">Request Invite</a>
      </nav>
    </div>
  </header>
</template>

<script setup>
const route = useRoute()

const isActive = (path) => route.path === path
</script>

<style scoped>
.header-nav {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(8px);
  border-bottom: 1px solid #E2E8F0;
}

.header-nav .container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: flex;
  justify-content: center;
  gap: 0;
  height: 4rem;
}

.nav-links {
  display: flex;
  gap: 1.5rem;
  align-items: center;
  list-style: none;
  margin: 0;
  padding: 0;
}

.nav-links a {
  color: #0F172A;
  font-weight: 600;
  text-decoration: none;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  transition: all 0.2s ease;
}

.nav-links a:hover {
  background: #F1F5F9;
}

.nav-links a.active {
  background: #F1F5F9;
}

.nav-links a.btn-invite {
  background: #D4AF37;
  color: #0F172A !important;
}

.nav-links a.btn-invite:hover {
  background: #B89B2F;
}
</style>
