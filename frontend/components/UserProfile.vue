<template>
  <div class="user-profile" :class="{ 'is-logged-in': isLoggedIn, 'is-logged-out': !isLoggedIn }">
    <button
      v-if="isLoggedIn"
      class="user-profile-trigger"
      @click="toggleDropdown"
      aria-expanded="isOpen"
      aria-haspopup="true"
      aria-label="Account menu"
    >
      <img v-if="avatarUrl" class="user-profile-avatar" :src="avatarUrl" :alt="userName" width="32" height="32" />
      <span v-else class="user-profile-avatar">U</span>
      <span class="user-profile-name">{{ userName }}</span>
      <svg class="user-profile-arrow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
    </button>

    <a v-else class="user-profile-trigger" href="/login" aria-label="Log in">
      <svg class="user-profile-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
      <span class="user-profile-label">Log in</span>
    </a>

    <ul v-if="isLoggedIn && isOpen" class="user-profile-dropdown" role="menu">
      <li role="menuitem"><a href="/my-account"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>My Account</a></li>
      <li role="menuitem"><a href="/marketplace"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>My Listings</a></li>
      <li role="menuitem"><a href="/orders"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 8 12 12 21 8"></polyline><line x1="12" y1="12" x2="12" y2="21"></line></svg>Orders</a></li>
      <li role="menuitem" class="divider"><hr /></li>
      <li role="menuitem"><a href="#" @click.prevent="logout"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>Log Out</a></li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const isOpen = ref(false)
const isLoggedIn = ref(false)
const userName = ref('Account')
const avatarUrl = ref(null)

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

const logout = async () => {
  try {
    await fetch('/wp-login.php?action=logout', { method: 'POST' })
    window.location.href = '/'
  } catch (e) {
    window.location.href = '/'
  }
}

onMounted(() => {
  // Check login status via a lightweight endpoint or cookie
  isLoggedIn.value = !!document.cookie.match(/wordpress_logged_in/)
  if (isLoggedIn.value) {
    userName.value = localStorage.getItem('snf_user_name') || 'Account'
    avatarUrl.value = localStorage.getItem('snf_user_avatar') || null
  }
})
</script>

<style scoped>
.user-profile {
  position: relative;
  display: inline-block;
}

.user-profile-trigger {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.5rem;
  border-radius: 0.5rem;
  color: #0F172A;
  font-weight: 600;
  font-size: 0.9375rem;
  transition: background 0.2s ease;
}

.user-profile-trigger:hover {
  background: #F1F5F9;
}

.user-profile-avatar {
  border-radius: 50%;
  object-fit: cover;
  background: #E2E8F0;
}

.user-profile-arrow {
  width: 14px;
  height: 14px;
}

.user-profile-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  min-width: 200px;
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  list-style: none;
  margin: 0;
  padding: 0.5rem 0;
  z-index: 200;
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(0.5rem);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.user-profile-dropdown li {
  margin: 0;
}

.user-profile-dropdown li.divider {
  margin: 0.25rem 0;
}

.user-profile-dropdown li.divider hr {
  border: 0;
  border-top: 1px solid #E2E8F0;
  margin: 0;
}

.user-profile-dropdown a {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.5rem 1rem;
  color: #334155;
  text-decoration: none;
  font-size: 0.9375rem;
  width: 100%;
}

.user-profile-dropdown a:hover {
  background: #F1F5F9;
  color: #0F172A;
  text-decoration: none;
}

.menu-icon {
  flex-shrink: 0;
}

.user-profile.is-logged-out .user-profile-trigger {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #0F172A;
  font-weight: 600;
  text-decoration: none;
  padding: 0.5rem 1rem;
  border-radius: 0.5rem;
  transition: background 0.2s ease;
}

.user-profile.is-logged-out .user-profile-trigger:hover {
  background: #F1F5F9;
  text-decoration: none;
}
</style>
