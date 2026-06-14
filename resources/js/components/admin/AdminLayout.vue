<template>
  <div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar" :class="{ 'sidebar-open': isSidebarOpen }">
      <div class="sidebar-header">
        <div class="logo">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg>
        </div>
        <div class="logo-text">
          <span class="brand">Putra Tour</span>
          <span class="badge">Admin Panel</span>
        </div>
        <button class="close-sidebar-btn" @click="isSidebarOpen = false">✕</button>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-group">Main Menu</div>
        <RouterLink to="/admin/dashboard" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">📊</span>
          Dashboard
        </RouterLink>
        <RouterLink to="/admin/bookings" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">🛍️</span>
          Bookings
        </RouterLink>
        <RouterLink to="/admin/calendar" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">📅</span>
          Calendar
        </RouterLink>

        <div class="nav-group">Catalog</div>
        <RouterLink to="/admin/packages" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">📦</span>
          Packages
        </RouterLink>
        <RouterLink to="/admin/categories" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">🏷️</span>
          Categories
        </RouterLink>
        <RouterLink to="/admin/quota" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">🎟️</span>
          Quota Manager
        </RouterLink>

        <div class="nav-group">System</div>
        <RouterLink to="/admin/settings" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">⚙️</span>
          Settings
        </RouterLink>
        <RouterLink to="/admin/server-status" class="nav-link" @click="closeMobileSidebar">
          <span class="nav-icon">🖥️</span>
          Server Status
        </RouterLink>
      </nav>

      <div class="sidebar-footer">
        <button class="btn-logout" @click="handleLogout">
          <span class="nav-icon">🚪</span>
          Logout
        </button>
      </div>
    </aside>

    <!-- Overlay for mobile sidebar -->
    <div v-if="isSidebarOpen" class="sidebar-overlay" @click="isSidebarOpen = false"></div>

    <!-- Main Content Area -->
    <div class="admin-main-wrapper">
      <header class="admin-header">
        <button class="menu-toggle" @click="isSidebarOpen = true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div class="header-title">
          {{ $route.meta.title || 'Admin Dashboard' }}
        </div>
        <div class="header-user">
          <div class="user-info">
            <span class="user-name">{{ auth.user?.name || 'Admin' }}</span>
            <span class="user-role">{{ auth.user?.email }}</span>
          </div>
          <div class="user-avatar">
            {{ auth.user?.name ? auth.user.name.charAt(0).toUpperCase() : 'A' }}
          </div>
        </div>
      </header>

      <main class="admin-content">
        <router-view v-slot="{ Component, route }">
          <transition :name="route.meta.transition || 'fade'" mode="out-in">
            <component :is="Component" :key="route.path" />
          </transition>
        </router-view>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth   = useAuthStore()
const isSidebarOpen = ref(false)

function closeMobileSidebar() {
  if (window.innerWidth <= 1024) {
    isSidebarOpen.value = false
  }
}

async function handleLogout() {
  await auth.logout()
  router.push('/admin/login')
}
</script>

<style scoped>
.admin-layout {
  display: flex;
  min-height: 100vh;
  background: var(--theme-bg-2);
}

/* Sidebar */
.admin-sidebar {
  width: 260px;
  background: var(--theme-bg);
  border-right: 1px solid var(--theme-border);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 100;
  transition: transform 0.3s ease;
}

.sidebar-header {
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  border-bottom: 1px solid var(--theme-border);
}

.logo {
  width: 40px; height: 40px;
  background: var(--theme-surface-active);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  color: var(--color-gold);
  border: 1px solid var(--theme-border-gold);
  flex-shrink: 0;
}

.logo-text {
  display: flex; flex-direction: column;
}
.brand { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--theme-text); }
.badge { font-size: 0.65rem; color: var(--color-gold); letter-spacing: 0.05em; text-transform: uppercase; }

.close-sidebar-btn {
  display: none;
  background: none; border: none;
  color: var(--theme-text-muted);
  font-size: 1.25rem;
  margin-left: auto;
  cursor: pointer;
}

.sidebar-nav {
  padding: 1.5rem 1rem;
  flex: 1;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.nav-group {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  color: var(--theme-text-muted);
  letter-spacing: 0.05em;
  margin: 1.5rem 0 0.5rem 0.5rem;
}
.nav-group:first-child { margin-top: 0; }

.nav-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  color: var(--theme-text-secondary);
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  transition: all 0.2s;
}

.nav-link:hover {
  background: var(--theme-surface);
  color: var(--theme-text);
}

.nav-link.router-link-active {
  background: var(--theme-surface-active);
  color: var(--color-gold);
  border-left: 3px solid var(--color-gold);
}

.nav-icon {
  font-size: 1.1rem;
  opacity: 0.8;
}
.nav-link.router-link-active .nav-icon { opacity: 1; }

.sidebar-footer {
  padding: 1rem;
  border-top: 1px solid var(--theme-border);
}

.btn-logout {
  width: 100%;
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  background: rgba(248,113,113,0.1);
  color: var(--color-error);
  border: 1px solid transparent;
  font-weight: 600; font-size: 0.9rem;
  cursor: pointer; transition: all 0.2s;
}
.btn-logout:hover {
  background: rgba(248,113,113,0.15);
  border-color: rgba(248,113,113,0.3);
}

/* Main Area */
.admin-main-wrapper {
  flex: 1;
  margin-left: 260px;
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.admin-header {
  height: 70px;
  background: var(--theme-bg);
  border-bottom: 1px solid var(--theme-border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 2rem;
  position: sticky;
  top: 0;
  z-index: 50;
}

.menu-toggle {
  display: none;
  background: none; border: none;
  color: var(--theme-text);
  cursor: pointer; padding: 0.5rem; margin-left: -0.5rem;
}

.header-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--theme-text);
}

.header-user {
  display: flex; align-items: center; gap: 1rem;
}

.user-info { display: flex; flex-direction: column; text-align: right; }
.user-name { font-size: 0.85rem; font-weight: 600; color: var(--theme-text); }
.user-role { font-size: 0.7rem; color: var(--theme-text-muted); }

.user-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: var(--color-gold);
  color: var(--color-navy-dark);
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 1rem;
}

.admin-content {
  padding: 2rem;
  flex: 1;
}

.sidebar-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,0.5);
  backdrop-filter: blur(2px);
  z-index: 90;
}

/* Responsive */
@media (max-width: 1024px) {
  .admin-sidebar {
    transform: translateX(-100%);
  }
  .admin-sidebar.sidebar-open {
    transform: translateX(0);
  }
  .close-sidebar-btn { display: block; }
  .admin-main-wrapper { margin-left: 0; }
  .menu-toggle { display: block; }
  .header-title { display: none; }
  .admin-header { padding: 0 1rem; }
  .admin-content { padding: 1.5rem 1rem; }
}
</style>
