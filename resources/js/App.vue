<template>
  <div id="app-wrapper">
    <template v-if="!isAdminRoute">
      <AppNavbar />
    </template>

    <main class="app-main" :class="{ 'admin-main': isAdminRoute }">
      <router-view v-slot="{ Component, route }">
        <transition :name="route.meta.transition || 'fade'" mode="out-in">
          <component :is="Component" :key="route.path" />
        </transition>
      </router-view>
    </main>

    <template v-if="!isAdminRoute">
      <AppFooter />
    </template>

    <!-- Global Toast Notifications -->
    <teleport to="body">
      <div class="toast-container" aria-live="polite">
        <transition-group name="slide-up">
          <div
            v-for="toast in toasts"
            :key="toast.id"
            class="toast"
            :class="toast.type"
            role="alert"
          >
            <span class="toast-icon">{{ toastIcon(toast.type) }}</span>
            <div class="toast-content">
              <p v-if="toast.title" class="toast-title">{{ toast.title }}</p>
              <p class="toast-message">{{ toast.message }}</p>
            </div>
            <button class="toast-close" @click="removeToast(toast.id)" aria-label="Close">✕</button>
          </div>
        </transition-group>
      </div>
    </teleport>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useUiStore } from '@/stores/ui'
import { useCustomerStore } from '@/stores/customer'
import { storeToRefs } from 'pinia'
import { useTheme } from '@/composables/useTheme'
import AppNavbar from '@/components/shared/AppNavbar.vue'
import AppFooter from '@/components/shared/AppFooter.vue'

const { t, locale } = useI18n()
const route  = useRoute()
const uiStore       = useUiStore()
const customerStore = useCustomerStore()
const { initTheme } = useTheme()

const { toasts } = storeToRefs(uiStore)
const { removeToast, fetchSiteSettings } = uiStore

const isAdminRoute = computed(() => route.path.startsWith('/admin'))

function toastIcon(type) {
  const icons = { success: '✓', error: '✕', warning: '⚠', info: 'ℹ' }
  return icons[type] || icons.info
}

onMounted(() => {
  // Init theme FIRST (prevent flash of wrong theme)
  initTheme()
  // Then load data
  fetchSiteSettings()
  customerStore.init()
  // Restore locale
  const savedLocale = localStorage.getItem('locale')
  if (savedLocale) locale.value = savedLocale
})
</script>

<style>
#app-wrapper {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: var(--theme-bg);
  color: var(--theme-text);
  transition: background-color 0.35s ease, color 0.35s ease;
}

.app-main {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.toast-icon {
  font-size: 1.1rem;
  font-weight: 700;
  min-width: 20px;
  margin-top: 1px;
}
.toast.success .toast-icon { color: var(--color-success); }
.toast.error   .toast-icon { color: var(--color-error); }
.toast.warning .toast-icon { color: var(--color-warning); }
.toast.info    .toast-icon { color: var(--color-gold); }

.toast-content { flex: 1; min-width: 0; }
.toast-title   { font-weight: 700; font-size: var(--text-sm); margin-bottom: var(--space-1); color: var(--theme-text); }
.toast-message { font-size: var(--text-sm); color: var(--theme-text-secondary); line-height: 1.4; }

.toast-close {
  background: none; border: none;
  color: var(--theme-text-muted);
  cursor: pointer; flex-shrink: 0;
  font-size: 0.75rem; padding: 4px;
  transition: color 0.2s;
}
.toast-close:hover { color: var(--theme-text); }
</style>
