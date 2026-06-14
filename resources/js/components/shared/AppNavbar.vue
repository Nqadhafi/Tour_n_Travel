<template>
  <nav class="app-navbar" :class="{ 'scrolled': isScrolled, 'menu-open': menuOpen }">
    <div class="navbar-inner">

      <!-- Logo -->
      <RouterLink to="/" class="navbar-logo" @click="closeMenu">
        <img v-if="siteLogo" :src="siteLogo" alt="Putra Tour Organizer" class="logo-img" />
        <span v-else class="logo-text">
          <span class="logo-main">Putra Tour</span>
          <span class="logo-sub">Organizer</span>
        </span>
      </RouterLink>

      <!-- Desktop Nav Links -->
      <div class="navbar-links">
        <RouterLink to="/"         class="nav-link" exact-active-class="active">{{ t('nav.home') }}</RouterLink>
        <RouterLink to="/packages" class="nav-link" active-class="active">{{ t('nav.packages') }}</RouterLink>
        <RouterLink to="/contact"  class="nav-link" active-class="active">{{ t('nav.contact') }}</RouterLink>
        <RouterLink to="/track"    class="nav-link track-link" active-class="active">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          {{ t('nav.track') }}
        </RouterLink>
      </div>

      <!-- Right Actions -->
      <div class="navbar-actions">
        <!-- Language Toggle -->
        <button class="lang-toggle" @click="toggleLocale" :title="locale === 'en' ? 'Switch to Indonesia' : 'Switch to English'">
          {{ locale === 'en' ? '🇮🇩 ID' : '🇬🇧 EN' }}
        </button>

        <!-- Theme Toggle -->
        <button
          class="theme-toggle"
          @click="toggleTheme"
          :title="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
          :aria-label="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
        >
          <Transition name="icon-flip" mode="out-in">
            <!-- Moon icon (dark mode active) -->
            <svg v-if="isDark" key="moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <!-- Sun icon (light mode active) -->
            <svg v-else key="sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="5"/>
              <line x1="12" y1="1" x2="12" y2="3"/>
              <line x1="12" y1="21" x2="12" y2="23"/>
              <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
              <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
              <line x1="1" y1="12" x2="3" y2="12"/>
              <line x1="21" y1="12" x2="23" y2="12"/>
              <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
              <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
          </Transition>
        </button>

        <!-- Cart Button -->
        <RouterLink to="/cart" class="cart-btn" @click="closeMenu">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span v-if="cartCount > 0" class="cart-badge">{{ cartCount }}</span>
        </RouterLink>

        <!-- Hamburger (mobile) -->
        <button class="hamburger" @click="toggleMenu" :class="{ open: menuOpen }" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <Transition name="mobile-menu">
      <div v-if="menuOpen" class="mobile-menu" @click.self="closeMenu">
        <div class="mobile-links">
          <RouterLink to="/"         class="mobile-link" @click="closeMenu">{{ t('nav.home') }}</RouterLink>
          <RouterLink to="/packages" class="mobile-link" @click="closeMenu">{{ t('nav.packages') }}</RouterLink>
          <RouterLink to="/contact"  class="mobile-link" @click="closeMenu">{{ t('nav.contact') }}</RouterLink>
          <RouterLink to="/track"    class="mobile-link" @click="closeMenu">{{ t('nav.track') }}</RouterLink>
          <RouterLink to="/cart"     class="mobile-link mobile-cart" @click="closeMenu">
            🛒 {{ t('nav.cart') }}
            <span v-if="cartCount > 0" class="mobile-cart-count">{{ cartCount }}</span>
          </RouterLink>

          <!-- Mobile bottom actions -->
          <div class="mobile-actions">
            <button class="mobile-action-btn" @click="toggleLocale">
              {{ locale === 'en' ? '🇮🇩 Bahasa Indonesia' : '🇬🇧 English' }}
            </button>
            <button class="mobile-action-btn theme-btn" @click="toggleTheme; closeMenu()">
              <span v-if="isDark">☀️ Light Mode</span>
              <span v-else>🌙 Dark Mode</span>
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </nav>

  <!-- Spacer -->
  <div class="navbar-spacer"></div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useCartStore } from '@/stores/cart'
import { useUiStore } from '@/stores/ui'
import { useTheme } from '@/composables/useTheme'
import { storeToRefs } from 'pinia'

const { t, locale } = useI18n()
const cartStore = useCartStore()
const uiStore   = useUiStore()
const { isDark, toggleTheme } = useTheme()

const { siteSettings } = storeToRefs(uiStore)

const isScrolled = ref(false)
const menuOpen   = ref(false)

const cartCount = computed(() => cartStore.totalItems)
const siteLogo  = computed(() => siteSettings.value?.app_logo || null)

function toggleLocale() {
  locale.value = locale.value === 'en' ? 'id' : 'en'
  localStorage.setItem('locale', locale.value)
}

function toggleMenu() { menuOpen.value = !menuOpen.value }
function closeMenu()  { menuOpen.value = false }

function onScroll() { isScrolled.value = window.scrollY > 60 }

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }))
onUnmounted(() => window.removeEventListener('scroll', onScroll))
</script>

<style scoped>
/* ─── Navbar base ───────────────────────────────────────────────── */
.app-navbar {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  padding: 0 1.5rem;
  height: 72px;
  display: flex;
  align-items: center;
  transition: all 0.35s ease;
  background: transparent;
}

.app-navbar.scrolled {
  background: var(--theme-navbar-bg);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--theme-border-gold);
  box-shadow: 0 4px 30px rgba(0,0,0,0.2);
  height: 64px;
}

.navbar-inner {
  width: 100%;
  max-width: 1280px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
}

/* ─── Logo ──────────────────────────────────────────────────────── */
.navbar-logo { text-decoration: none; display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0; }
.logo-img    { height: 38px; width: auto; object-fit: contain; }
.logo-text   { display: flex; flex-direction: column; line-height: 1.1; }
.logo-main   { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--color-gold); letter-spacing: 0.02em; }
.logo-sub    { font-size: 0.6rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--theme-text-muted); }

/* ─── Desktop links ─────────────────────────────────────────────── */
.navbar-links { display: flex; align-items: center; gap: 0.25rem; flex: 1; justify-content: center; }

.nav-link {
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
  font-weight: 500;
  letter-spacing: 0.05em;
  color: var(--theme-navbar-text);
  text-decoration: none;
  border-radius: 6px;
  transition: all 0.2s;
  display: flex; align-items: center; gap: 0.4rem;
}
.nav-link:hover, .nav-link.active {
  color: var(--theme-navbar-text-hover);
  background: var(--theme-surface-active);
}
.track-link { border: 1px solid var(--theme-border-gold); }
.track-link:hover { border-color: var(--color-gold); }

/* ─── Actions ───────────────────────────────────────────────────── */
.navbar-actions { display: flex; align-items: center; gap: 0.6rem; flex-shrink: 0; }

.lang-toggle {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  color: var(--theme-navbar-text);
  padding: 0.35rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  cursor: pointer;
  transition: all 0.2s;
  letter-spacing: 0.05em;
}
.lang-toggle:hover {
  background: var(--theme-surface-active);
  border-color: var(--color-gold);
  color: var(--color-gold);
}

/* ─── Theme Toggle ──────────────────────────────────────────────── */
.theme-toggle {
  width: 36px; height: 36px;
  display: flex; align-items: center; justify-content: center;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 50%;
  color: var(--theme-navbar-text);
  cursor: pointer;
  transition: all 0.3s;
  flex-shrink: 0;
  position: relative;
  overflow: hidden;
}
.theme-toggle:hover {
  background: var(--theme-surface-active);
  border-color: var(--color-gold);
  color: var(--color-gold);
  transform: rotate(15deg) scale(1.05);
}

/* Icon flip animation */
.icon-flip-enter-active, .icon-flip-leave-active {
  transition: all 0.25s ease;
}
.icon-flip-enter-from {
  opacity: 0;
  transform: rotate(-90deg) scale(0.5);
}
.icon-flip-leave-to {
  opacity: 0;
  transform: rotate(90deg) scale(0.5);
}

/* ─── Cart ──────────────────────────────────────────────────────── */
.cart-btn {
  position: relative;
  width: 36px; height: 36px;
  display: flex; align-items: center; justify-content: center;
  background: var(--theme-surface-active);
  border: 1px solid var(--theme-border-gold);
  border-radius: 50%;
  color: var(--color-gold);
  text-decoration: none;
  transition: all 0.2s;
}
.cart-btn:hover { background: rgba(201,168,76,0.2); transform: translateY(-1px); }
.cart-badge {
  position: absolute; top: -4px; right: -4px;
  min-width: 18px; height: 18px;
  background: var(--color-gold);
  color: var(--color-navy-dark);
  font-size: 0.65rem; font-weight: 700;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  padding: 0 4px;
}

/* ─── Hamburger ─────────────────────────────────────────────────── */
.hamburger {
  display: none;
  flex-direction: column;
  justify-content: center;
  gap: 5px;
  width: 36px; height: 36px;
  background: none; border: none;
  cursor: pointer; padding: 4px;
}
.hamburger span {
  display: block; width: 100%; height: 2px;
  background: var(--theme-navbar-text);
  border-radius: 2px;
  transition: all 0.3s;
  transform-origin: center;
}
.hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.hamburger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
.hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

/* ─── Mobile Menu ───────────────────────────────────────────────── */
.mobile-menu {
  position: fixed;
  top: 64px; left: 0; right: 0; bottom: 0;
  background: var(--theme-navbar-bg);
  backdrop-filter: blur(20px);
  display: flex;
  flex-direction: column;
  z-index: 999;
}
.mobile-links {
  display: flex;
  flex-direction: column;
  padding: 1.5rem;
  gap: 0.25rem;
}
.mobile-link {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1rem 1.25rem;
  font-size: 1.05rem; font-weight: 500;
  color: var(--theme-text);
  text-decoration: none;
  border-radius: 12px;
  border-bottom: 1px solid var(--theme-border);
  transition: all 0.2s;
}
.mobile-link:hover, .mobile-link.router-link-active {
  color: var(--color-gold);
  background: var(--theme-surface-active);
}
.mobile-cart {
  border: 1px solid var(--theme-border-gold);
  margin-top: 0.5rem; color: var(--color-gold);
}
.mobile-cart-count {
  min-width: 22px; height: 22px;
  background: var(--color-gold);
  color: var(--color-navy-dark);
  font-size: 0.75rem; font-weight: 700;
  border-radius: 11px;
  display: flex; align-items: center; justify-content: center;
}

.mobile-actions {
  display: flex; flex-direction: column; gap: 0.5rem;
  margin-top: 1.25rem; padding: 0 0.25rem;
}
.mobile-action-btn {
  width: 100%; padding: 0.75rem 1.25rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 12px;
  color: var(--theme-text-secondary);
  font-size: 0.9rem; cursor: pointer;
  transition: all 0.2s; text-align: left;
}
.mobile-action-btn:hover { background: var(--theme-surface-hover); color: var(--theme-text); }
.mobile-action-btn.theme-btn:hover { background: var(--theme-surface-active); color: var(--color-gold); }

/* ─── Mobile menu transition ────────────────────────────────────── */
.mobile-menu-enter-active, .mobile-menu-leave-active { transition: opacity 0.25s, transform 0.25s; }
.mobile-menu-enter-from, .mobile-menu-leave-to { opacity: 0; transform: translateY(-10px); }

/* ─── Spacer ─────────────────────────────────────────────────────── */
.navbar-spacer { height: 72px; }

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
  .navbar-links { display: none; }
  .lang-toggle  { display: none; }
  .hamburger    { display: flex; }
}
</style>
