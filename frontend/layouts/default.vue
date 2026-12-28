<template>
  <div class="default-layout">
    <HeaderNav />
    <UserProfile />

    <main class="main-content">
      <slot />
    </main>

    <FooterNav />
  </div>
</template>

<script setup>
import HeaderNav from '@/components/HeaderNav.vue'
import UserProfile from '@/components/UserProfile.vue'
import FooterNav from '@/components/FooterNav.vue'
</script>

<style scoped>
.default-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.main-content {
  flex: 1;
  padding: 2rem 0;
}
</style>
