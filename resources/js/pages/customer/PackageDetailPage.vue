<template>
  <div class="pkg-detail" v-if="pkg">

    <!-- ═══ GALLERY HERO ════════════════════════════════════════════ -->
    <section class="gallery-hero" @touchstart="touchStart" @touchend="touchEnd">
      <div class="gallery-track" :style="{ transform: `translateX(-${activeSlide * 100}%)` }">
        <div
          v-for="(img, i) in galleryImages"
          :key="i"
          class="gallery-slide"
          :style="img.url ? `background-image: url(${img.url})` : ''"
          :class="{ 'slide-placeholder': !img.url }"
        >
          <span v-if="!img.url" class="slide-icon">🌴</span>
        </div>
      </div>

      <!-- Overlay -->
      <div class="gallery-overlay"></div>

      <!-- Navigation -->
      <button v-if="galleryImages.length > 1" class="gallery-nav prev" @click="prevSlide" aria-label="Previous">‹</button>
      <button v-if="galleryImages.length > 1" class="gallery-nav next" @click="nextSlide" aria-label="Next">›</button>

      <!-- Dots -->
      <div class="gallery-dots">
        <button
          v-for="(_, i) in galleryImages"
          :key="i"
          :class="['dot', { active: activeSlide === i }]"
          @click="activeSlide = i"
        />
      </div>

      <!-- Package headline on hero -->
      <div class="hero-info container">
        <span v-if="pkg.category" class="hero-cat">{{ pkg.category.icon }} {{ getLocale(pkg.category.name) }}</span>
        <h1 class="hero-title">{{ getLocale(pkg.name) }}</h1>
        <p v-if="pkg.tagline" class="hero-tagline">{{ getLocale(pkg.tagline) }}</p>
        <div class="hero-meta">
          <span class="meta-chip">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ pkg.duration_label }}
          </span>
          <span v-if="pkg.min_pax" class="meta-chip">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Min {{ pkg.min_pax }} pax
          </span>
        </div>
      </div>
    </section>

    <!-- ═══ CONTENT LAYOUT ═════════════════════════════════════════ -->
    <div class="detail-layout container">

      <!-- LEFT: Main Content -->
      <div class="detail-main">

        <!-- Tab nav -->
        <nav class="tab-nav" aria-label="Package sections">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            :class="['tab-btn', { active: activeTab === tab.id }]"
            @click="activeTab = tab.id"
          >{{ tab.label }}</button>
        </nav>

        <!-- ── Tab: Overview ─────────────────────────────────────── -->
        <div v-if="activeTab === 'overview'" class="tab-content">
          <div v-if="pkg.highlights?.length" class="highlights">
            <h3 class="sub-heading">Highlights</h3>
            <ul class="highlight-list">
              <li v-for="(h, i) in pkg.highlights" :key="i" class="highlight-item">
                <span class="highlight-dot">✦</span>{{ h }}
              </li>
            </ul>
          </div>
          <div v-if="pkg.description" class="description">
            <h3 class="sub-heading">Overview</h3>
            <div class="description-text" v-html="formattedDescription"></div>
          </div>
        </div>

        <!-- ── Tab: Itinerary ────────────────────────────────────── -->
        <div v-if="activeTab === 'itinerary'" class="tab-content">
          <div v-if="pkg.days?.length === 0" class="empty-tab">
            <p>Itinerary details coming soon.</p>
          </div>
          <div v-else class="itinerary-list">
            <div
              v-for="day in pkg.days"
              :key="day.id"
              class="itinerary-day"
              :class="{ open: openDay === day.day_number }"
            >
              <button class="day-header" @click="toggleDay(day.day_number)">
                <div class="day-num">
                  <span class="day-label">DAY</span>
                  <span class="day-n">{{ day.day_number }}</span>
                </div>
                <div class="day-info">
                  <span class="day-title">{{ getLocale(day.title) }}</span>
                  <span v-if="day.accommodation" class="day-hotel">🏨 {{ day.accommodation }}</span>
                </div>
                <svg class="day-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="day-body" v-if="openDay === day.day_number">
                <p v-if="day.description" class="day-desc">{{ getLocale(day.description) }}</p>
                <div v-if="day.activities?.length" class="day-activities">
                  <div v-for="(act, i) in day.activities" :key="i" class="activity-item">
                    <span class="act-time" v-if="act.time">{{ act.time }}</span>
                    <span class="act-name">{{ act.name || act }}</span>
                  </div>
                </div>
                <div v-if="day.meals_included?.length" class="day-meals">
                  <span class="meal-chip" v-for="m in day.meals_included" :key="m">🍽 {{ m }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ── Tab: Inclusions ───────────────────────────────────── -->
        <div v-if="activeTab === 'inclusions'" class="tab-content">
          <div class="inclusion-grid">
            <div class="inclusion-col">
              <h3 class="sub-heading incl">✅ What's Included</h3>
              <ul class="incl-list">
                <li
                  v-for="item in inclusions.filter(i => i.type === 'include')"
                  :key="item.id"
                  class="incl-item"
                >
                  <span class="incl-icon">{{ item.icon || '✓' }}</span>
                  {{ getLocale(item.content) }}
                </li>
                <li v-if="!inclusions.filter(i => i.type === 'include').length" class="incl-empty">
                  See package details for inclusions
                </li>
              </ul>
            </div>
            <div class="inclusion-col">
              <h3 class="sub-heading excl">❌ Not Included</h3>
              <ul class="incl-list">
                <li
                  v-for="item in inclusions.filter(i => i.type === 'exclude')"
                  :key="item.id"
                  class="incl-item excl"
                >
                  <span class="incl-icon">{{ item.icon || '✗' }}</span>
                  {{ getLocale(item.content) }}
                </li>
                <li v-if="!inclusions.filter(i => i.type === 'exclude').length" class="incl-empty">
                  —
                </li>
              </ul>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT: Booking Widget -->
      <aside class="booking-widget" :class="{ sticky: widgetSticky }">
        <div class="widget-card">
          <div class="widget-price">
            <span class="price-from">From</span>
            <span class="price-val">{{ formatIDR(pkg.price_from) }}</span>
            <span class="price-per">/ person</span>
          </div>

          <!-- Tier selector -->
          <div class="widget-field">
            <label class="widget-label">Package Tier</label>
            <div class="tier-options">
              <button
                v-for="t in pkg.tiers"
                :key="t.id"
                :class="['tier-opt', { active: selectedTier?.id === t.id }]"
                @click="selectTier(t)"
              >
                <span class="tier-opt-name">{{ t.name }}</span>
                <span class="tier-opt-price">{{ formatIDR(t.price_per_pax) }}<span class="tier-per">/pax</span></span>
                <span class="tier-opt-range">{{ t.min_pax }}{{ t.max_pax ? `–${t.max_pax}` : '+' }} pax</span>
              </button>
            </div>
          </div>

          <!-- Pax count -->
          <div class="widget-field">
            <label class="widget-label">Number of Persons</label>
            <div class="pax-ctrl">
              <button class="pax-btn" @click="adjustPax(-1)" :disabled="paxCount <= minPax">−</button>
              <span class="pax-val">{{ paxCount }}</span>
              <button class="pax-btn" @click="adjustPax(1)" :disabled="maxPax > 0 && paxCount >= maxPax">+</button>
            </div>
            <p v-if="selectedTier" class="pax-hint">
              {{ selectedTier.min_pax }}–{{ selectedTier.max_pax || '∞' }} persons
            </p>
          </div>

          <!-- Travel date -->
          <div class="widget-field">
            <label class="widget-label">Travel Date</label>
            <input
              type="date"
              class="widget-input"
              v-model="travelDate"
              :min="minDate"
              @change="checkQuota"
            />
          </div>

          <!-- Availability badge -->
          <div v-if="quotaStatus" class="quota-badge" :class="quotaStatus.type">
            {{ quotaStatus.icon }} {{ quotaStatus.label }}
          </div>

          <!-- Price summary -->
          <div v-if="selectedTier && paxCount > 0" class="price-summary">
            <div class="sum-row">
              <span>{{ paxCount }} pax × {{ formatIDR(selectedTier.price_per_pax) }}</span>
              <span class="sum-total">{{ formatIDR(selectedTier.price_per_pax * paxCount) }}</span>
            </div>
          </div>

          <!-- Add to cart -->
          <button
            class="btn-add-cart"
            :disabled="!canAddToCart || addingToCart"
            @click="addToCart"
          >
            <span v-if="addingToCart" class="btn-spinner"></span>
            <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            {{ addingToCart ? 'Adding...' : 'Add to Cart' }}
          </button>

          <p class="widget-note">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Free cancellation · Confirmation via WhatsApp
          </p>

          <!-- WA direct -->
          <a
            v-if="waNumber"
            :href="waLink"
            target="_blank"
            class="btn-wa"
          >
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Chat on WhatsApp
          </a>
        </div>
      </aside>
    </div>

  </div>

  <!-- Loading skeleton -->
  <div v-else-if="loading" class="detail-loading container">
    <div class="sk-hero"></div>
    <div class="sk-body">
      <div class="sk-main">
        <div class="sk-line lg"></div>
        <div class="sk-line md"></div>
        <div class="sk-line sm"></div>
      </div>
      <div class="sk-aside"></div>
    </div>
  </div>

  <!-- Not found -->
  <div v-else class="not-found container">
    <h2>Package not found</h2>
    <RouterLink to="/packages" class="btn-back">← Back to Packages</RouterLink>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useCartStore } from '@/stores/cart'
import { useUiStore } from '@/stores/ui'
import { storeToRefs } from 'pinia'
import axios from 'axios'

const route   = useRoute()
const { locale } = useI18n()
const cartStore = useCartStore()
const uiStore   = useUiStore()
const { siteSettings } = storeToRefs(uiStore)

// ─── State ──────────────────────────────────────────────────────
const pkg          = ref(null)
const loading      = ref(true)
const activeSlide  = ref(0)
const activeTab    = ref('overview')
const openDay      = ref(1)
const selectedTier = ref(null)
const paxCount     = ref(2)
const travelDate   = ref('')
const quotaStatus  = ref(null)
const addingToCart = ref(false)
const widgetSticky = ref(false)
let touchX = 0

const tabs = [
  { id: 'overview',   label: 'Overview' },
  { id: 'itinerary',  label: 'Itinerary' },
  { id: 'inclusions', label: "What's Included" },
]

// ─── Computed ────────────────────────────────────────────────────
const galleryImages = computed(() => {
  const imgs = []
  if (pkg.value?.galleries?.length) {
    pkg.value.galleries.forEach(g => imgs.push({ url: g.image_path }))
  } else if (pkg.value?.thumbnail) {
    imgs.push({ url: pkg.value.thumbnail })
  } else {
    imgs.push({ url: null })
  }
  return imgs
})

const inclusions = computed(() => pkg.value?.inclusions?.filter(i => !i.tier_id || i.tier_id === selectedTier.value?.id) ?? [])

const minDate = computed(() => {
  const d = new Date()
  d.setDate(d.getDate() + 1)
  return d.toISOString().split('T')[0]
})

const minPax = computed(() => selectedTier.value?.min_pax ?? 1)
const maxPax = computed(() => selectedTier.value?.max_pax ?? 0)

const canAddToCart = computed(() =>
  selectedTier.value && paxCount.value >= minPax.value && travelDate.value && quotaStatus.value?.type !== 'full'
)

const formattedDescription = computed(() => {
  const d = pkg.value?.description
  const text = typeof d === 'string' ? d : (d?.[locale.value] || d?.en || '')
  return text.replace(/\n/g, '<br>')
})

const waNumber = computed(() => siteSettings.value?.contact_whatsapp)
const waLink   = computed(() => {
  const pkgName = getLocale(pkg.value?.name)
  return `https://wa.me/${waNumber.value}?text=${encodeURIComponent(`Halo, saya tertarik dengan paket: ${pkgName}`)}`
})

// ─── Methods ─────────────────────────────────────────────────────
function getLocale(val) {
  if (!val) return ''
  if (typeof val === 'string') return val
  return val[locale.value] || val.en || Object.values(val)[0] || ''
}

function formatIDR(n) {
  if (!n) return '-'
  return 'IDR ' + new Intl.NumberFormat('id-ID').format(n)
}

function nextSlide() {
  activeSlide.value = (activeSlide.value + 1) % galleryImages.value.length
}
function prevSlide() {
  activeSlide.value = (activeSlide.value - 1 + galleryImages.value.length) % galleryImages.value.length
}
function touchStart(e) { touchX = e.changedTouches[0].clientX }
function touchEnd(e) {
  const diff = touchX - e.changedTouches[0].clientX
  if (Math.abs(diff) > 50) diff > 0 ? nextSlide() : prevSlide()
}

let slideTimer = null
function startAutoSlide() {
  slideTimer = setInterval(nextSlide, 5000)
}
function stopAutoSlide() {
  clearInterval(slideTimer)
}

function toggleDay(n) {
  openDay.value = openDay.value === n ? null : n
}

function selectTier(tier) {
  selectedTier.value = tier
  // Auto-adjust pax to fit tier
  if (paxCount.value < tier.min_pax) paxCount.value = tier.min_pax
  if (tier.max_pax && paxCount.value > tier.max_pax) paxCount.value = tier.max_pax
}

function adjustPax(delta) {
  const next = paxCount.value + delta
  if (next < minPax.value) return
  if (maxPax.value > 0 && next > maxPax.value) return
  paxCount.value = next

  // Auto-switch tier if pax no longer fits current tier
  if (pkg.value?.tiers) {
    const match = pkg.value.tiers.find(t =>
      paxCount.value >= t.min_pax && (!t.max_pax || paxCount.value <= t.max_pax)
    )
    if (match && match.id !== selectedTier.value?.id) {
      selectedTier.value = match
    }
  }
}

async function checkQuota() {
  if (!travelDate.value || !pkg.value) return
  try {
    const { data } = await axios.get(`/api/public/quota/${pkg.value.slug}`, {
      params: { date: travelDate.value }
    })
    const remaining = data.remaining ?? null
    if (remaining === null) {
      quotaStatus.value = { type: 'open', icon: '✓', label: 'Available — No quota limit' }
    } else if (remaining <= 0) {
      quotaStatus.value = { type: 'full', icon: '✕', label: 'Fully booked on this date' }
    } else if (remaining <= 3) {
      quotaStatus.value = { type: 'limited', icon: '⚡', label: `Only ${remaining} slots left!` }
    } else {
      quotaStatus.value = { type: 'open', icon: '✓', label: `${remaining} slots available` }
    }
  } catch {
    quotaStatus.value = { type: 'open', icon: '✓', label: 'Available' }
  }
}

async function addToCart() {
  if (!canAddToCart.value) return
  addingToCart.value = true
  try {
    const result = await cartStore.addItem({
      packageId:  pkg.value.id,
      tierId:     selectedTier.value.id,
      travelDate: travelDate.value,
      paxCount:   paxCount.value,
    })
    if (result.success) {
      uiStore.addToast({ type: 'success', message: '🛒 Added to cart!', title: pkg.value?.name?.en || 'Package' })
    } else {
      uiStore.addToast({ type: 'error', message: result.message })
    }
  } finally {
    addingToCart.value = false
  }
}

function onScroll() {
  widgetSticky.value = window.scrollY > 400
}

async function fetchPackage() {
  loading.value = true
  try {
    const { data } = await axios.get(`/api/public/packages/${route.params.slug}`)
    pkg.value = data.data
    // Auto-select first tier
    if (pkg.value.tiers?.length) {
      selectTier(pkg.value.tiers[0])
    }
    // Open first day
    if (pkg.value.days?.length) openDay.value = 1
  } catch (e) {
    pkg.value = null
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchPackage()
  startAutoSlide()
  window.addEventListener('scroll', onScroll, { passive: true })
})
onUnmounted(() => {
  stopAutoSlide()
  window.removeEventListener('scroll', onScroll)
})
</script>

<style scoped>
/* ─── Gallery Hero ───────────────────────────────────────────────── */
.gallery-hero {
  position: relative;
  height: 70vh;
  min-height: 450px;
  overflow: hidden;
  cursor: grab;
  user-select: none;
}
.gallery-track {
  display: flex;
  height: 100%;
  transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.gallery-slide {
  flex-shrink: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  background-color: var(--theme-surface-2);
  display: flex;
  align-items: center;
  justify-content: center;
}
.slide-icon { font-size: 4rem; opacity: 0.4; }
.gallery-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to bottom, rgba(8,15,40,0.2) 0%, rgba(8,15,40,0.75) 100%);
}

.gallery-nav {
  position: absolute; top: 50%; transform: translateY(-50%);
  width: 44px; height: 44px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 50%; color: var(--theme-text);
  font-size: 1.4rem; cursor: pointer;
  transition: all 0.2s;
  display: flex; align-items: center; justify-content: center;
  backdrop-filter: blur(8px);
  z-index: 2;
}
.gallery-nav:hover { background: var(--color-gold); color: var(--color-navy-dark); border-color: var(--color-gold); }
.gallery-nav.prev { left: 1rem; }
.gallery-nav.next { right: 1rem; }

.gallery-dots {
  position: absolute; bottom: 5rem; left: 50%; transform: translateX(-50%);
  display: flex; gap: 6px; z-index: 2;
}
.dot {
  width: 8px; height: 8px; border-radius: 50%;
  background: rgba(255,255,255,0.4); border: none; cursor: pointer;
  transition: all 0.2s;
}
.dot.active { background: var(--color-gold); width: 22px; border-radius: 4px; }

/* Hero info overlay */
.hero-info {
  position: absolute; bottom: 1.5rem; left: 50%; transform: translateX(-50%);
  width: 100%; z-index: 2; color: #f7f4ef;
}
.hero-cat {
  display: inline-block;
  font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase;
  color: var(--color-gold); margin-bottom: 0.6rem;
}
.hero-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.6rem, 4vw, 2.8rem);
  font-weight: 700; color: #f7f4ef; line-height: 1.2;
  margin-bottom: 0.4rem;
  text-shadow: 0 2px 12px rgba(0,0,0,0.4);
}
.hero-tagline { font-size: 0.95rem; color: rgba(247,244,239,0.75); margin-bottom: 0.75rem; }
.hero-meta { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.meta-chip {
  display: inline-flex; align-items: center; gap: 0.35rem;
  padding: 0.3rem 0.75rem;
  background: rgba(0,0,0,0.4);
  border: 1px solid rgba(201,168,76,0.3);
  border-radius: 20px; font-size: 0.8rem; color: var(--color-gold);
}

/* ─── Layout ──────────────────────────────────────────────────────── */
.detail-layout {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 2.5rem;
  padding-top: 2rem;
  padding-bottom: 4rem;
  align-items: start;
}
.container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }

/* ─── Tab Nav ─────────────────────────────────────────────────────── */
.tab-nav {
  display: flex; gap: 0;
  border-bottom: 1px solid var(--theme-border);
  margin-bottom: 2rem;
  overflow-x: auto;
}
.tab-btn {
  padding: 0.75rem 1.25rem;
  font-size: 0.875rem; font-weight: 500;
  color: var(--theme-text-muted);
  background: none; border: none;
  border-bottom: 2px solid transparent;
  cursor: pointer; transition: all 0.2s;
  white-space: nowrap;
  margin-bottom: -1px;
}
.tab-btn:hover { color: var(--theme-text); }
.tab-btn.active { color: var(--color-gold); border-bottom-color: var(--color-gold); }
.tab-content { min-height: 300px; }

/* ─── Overview ────────────────────────────────────────────────────── */
.sub-heading {
  font-family: 'Playfair Display', serif;
  font-size: 1.15rem; font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 1rem;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid var(--theme-border);
}
.sub-heading.incl { color: var(--color-success); }
.sub-heading.excl { color: var(--color-error); }

.highlights { margin-bottom: 2rem; }
.highlight-list { display: flex; flex-direction: column; gap: 0.6rem; }
.highlight-item {
  display: flex; align-items: flex-start; gap: 0.6rem;
  font-size: 0.9rem; color: var(--theme-text-secondary);
}
.highlight-dot { color: var(--color-gold); font-size: 0.6rem; margin-top: 0.3rem; flex-shrink: 0; }

.description { margin-top: 2rem; }
.description-text { font-size: 0.9rem; line-height: 1.8; color: var(--theme-text-secondary); }

/* ─── Itinerary ───────────────────────────────────────────────────── */
.itinerary-list { display: flex; flex-direction: column; gap: 0.75rem; }
.itinerary-day {
  border: 1px solid var(--theme-border);
  border-radius: 12px;
  overflow: hidden;
  transition: border-color 0.2s;
}
.itinerary-day.open { border-color: var(--theme-border-gold); }

.day-header {
  display: flex; align-items: center; gap: 1rem;
  width: 100%; padding: 1rem 1.25rem;
  background: none; border: none; cursor: pointer;
  text-align: left; transition: background 0.2s;
}
.day-header:hover { background: var(--theme-surface); }
.itinerary-day.open .day-header { background: var(--theme-surface-active); }

.day-num {
  display: flex; flex-direction: column; align-items: center;
  min-width: 42px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 8px;
  padding: 0.3rem 0.5rem;
}
.day-label { font-size: 0.55rem; letter-spacing: 0.1em; color: var(--color-gold); text-transform: uppercase; }
.day-n { font-size: 1.1rem; font-weight: 700; color: var(--color-gold); line-height: 1; }
.day-info { flex: 1; }
.day-title { display: block; font-weight: 600; color: var(--theme-text); font-size: 0.9rem; }
.day-hotel { display: block; font-size: 0.78rem; color: var(--theme-text-muted); margin-top: 0.15rem; }
.day-chevron { color: var(--theme-text-muted); transition: transform 0.25s; flex-shrink: 0; }
.itinerary-day.open .day-chevron { transform: rotate(180deg); }

.day-body { padding: 1.25rem; border-top: 1px solid var(--theme-border); }
.day-desc { font-size: 0.875rem; color: var(--theme-text-secondary); line-height: 1.6; margin-bottom: 1rem; }
.day-activities { display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem; }
.activity-item { display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.85rem; }
.act-time { color: var(--color-gold); font-weight: 600; min-width: 55px; flex-shrink: 0; font-size: 0.8rem; }
.act-name { color: var(--theme-text-secondary); }
.day-meals { display: flex; gap: 0.4rem; flex-wrap: wrap; }
.meal-chip {
  padding: 0.2rem 0.6rem;
  background: var(--theme-surface-active);
  border: 1px solid var(--theme-border-gold);
  border-radius: 20px; font-size: 0.75rem; color: var(--color-gold);
}

/* ─── Inclusions ──────────────────────────────────────────────────── */
.inclusion-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
.incl-list { display: flex; flex-direction: column; gap: 0.6rem; }
.incl-item { display: flex; align-items: flex-start; gap: 0.6rem; font-size: 0.875rem; color: var(--theme-text-secondary); }
.incl-item.excl { color: var(--theme-text-muted); text-decoration: line-through; }
.incl-icon { font-size: 0.9rem; color: var(--color-gold); flex-shrink: 0; margin-top: 1px; }
.incl-empty { color: var(--theme-text-muted); font-style: italic; font-size: 0.85rem; }

/* ─── Booking Widget ─────────────────────────────────────────────── */
.booking-widget { position: sticky; top: 90px; }
.widget-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 20px;
  padding: 1.5rem;
  box-shadow: var(--theme-card-shadow);
}

.widget-price { margin-bottom: 1.5rem; text-align: center; }
.price-from { display: block; font-size: 0.75rem; color: var(--theme-text-muted); text-transform: uppercase; letter-spacing: 0.1em; }
.price-val  { display: block; font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--color-gold); }
.price-per  { font-size: 0.8rem; color: var(--theme-text-muted); }

.widget-field { margin-bottom: 1.25rem; }
.widget-label { display: block; font-size: 0.78rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: var(--theme-text-secondary); margin-bottom: 0.6rem; }

.tier-options { display: flex; flex-direction: column; gap: 0.5rem; }
.tier-opt {
  display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
  padding: 0.75rem 1rem;
  background: var(--theme-surface-2);
  border: 1.5px solid var(--theme-border);
  border-radius: 10px; cursor: pointer;
  transition: all 0.2s; text-align: left;
}
.tier-opt:hover { border-color: var(--theme-border-gold); }
.tier-opt.active { border-color: var(--color-gold); background: var(--theme-surface-active); }
.tier-opt-name  { font-weight: 600; font-size: 0.85rem; color: var(--theme-text); }
.tier-opt-price { font-size: 0.85rem; color: var(--color-gold); font-weight: 700; }
.tier-per       { font-size: 0.7rem; font-weight: 400; color: var(--theme-text-muted); }
.tier-opt-range { font-size: 0.72rem; color: var(--theme-text-muted); }

.pax-ctrl {
  display: flex; align-items: center; gap: 1rem;
  background: var(--theme-surface-2);
  border: 1px solid var(--theme-border);
  border-radius: 10px; padding: 0.5rem 1rem;
  width: fit-content;
}
.pax-btn {
  width: 30px; height: 30px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border); border-radius: 50%;
  color: var(--theme-text); font-size: 1.1rem; cursor: pointer;
  transition: all 0.2s;
  display: flex; align-items: center; justify-content: center;
}
.pax-btn:hover:not(:disabled) { background: var(--color-gold); color: var(--color-navy-dark); border-color: var(--color-gold); }
.pax-btn:disabled { opacity: 0.3; cursor: not-allowed; }
.pax-val { font-size: 1.1rem; font-weight: 700; color: var(--theme-text); min-width: 24px; text-align: center; }
.pax-hint { font-size: 0.75rem; color: var(--theme-text-muted); margin-top: 0.4rem; }

.widget-input {
  width: 100%;
  padding: 0.65rem 1rem;
  background: var(--theme-input-bg);
  border: 1.5px solid var(--theme-input-border);
  border-radius: 10px;
  color: var(--theme-input-text);
  font-size: 0.875rem; outline: none;
  transition: border-color 0.2s;
}
.widget-input:focus { border-color: var(--color-gold); }

.quota-badge {
  padding: 0.5rem 0.875rem;
  border-radius: 8px;
  font-size: 0.8rem; font-weight: 600;
  margin-bottom: 1rem;
}
.quota-badge.open    { background: rgba(52,211,153,0.12); color: var(--color-success); }
.quota-badge.limited { background: rgba(251,191,36,0.12); color: var(--color-warning); }
.quota-badge.full    { background: rgba(248,113,113,0.12); color: var(--color-error); }

.price-summary {
  background: var(--theme-surface-2);
  border-radius: 10px; padding: 0.875rem 1rem;
  margin-bottom: 1rem;
}
.sum-row { display: flex; justify-content: space-between; font-size: 0.875rem; color: var(--theme-text-secondary); }
.sum-total { font-weight: 700; color: var(--color-gold); }

.btn-add-cart {
  width: 100%;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.875rem;
  background: linear-gradient(135deg, var(--color-gold) 0%, var(--color-gold-dark) 100%);
  color: var(--color-navy-dark);
  font-weight: 700; font-size: 0.95rem;
  border: none; border-radius: 12px;
  cursor: pointer; transition: all 0.3s;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
  margin-bottom: 0.75rem;
}
.btn-add-cart:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(201,168,76,0.5); }
.btn-add-cart:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
.btn-spinner {
  width: 16px; height: 16px;
  border: 2px solid rgba(27,58,110,0.3);
  border-top-color: var(--color-navy-dark);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.widget-note {
  display: flex; align-items: center; gap: 0.4rem;
  font-size: 0.75rem; color: var(--theme-text-muted);
  text-align: center; justify-content: center;
  margin-bottom: 1rem;
}

.btn-wa {
  width: 100%;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.75rem;
  background: #25d366;
  color: #fff;
  font-weight: 600; font-size: 0.875rem;
  border-radius: 12px; text-decoration: none;
  transition: all 0.2s;
}
.btn-wa:hover { background: #1da551; transform: translateY(-1px); }

/* ─── Loading skeleton ────────────────────────────────────────────── */
.detail-loading { padding: 2rem 1.5rem; }
.sk-hero { height: 70vh; min-height: 350px; border-radius: 0 0 16px 16px; background: var(--theme-skeleton-base); margin: 0 -1.5rem; }
.sk-body { display: grid; grid-template-columns: 1fr 360px; gap: 2.5rem; margin-top: 2rem; }
.sk-main { display: flex; flex-direction: column; gap: 1rem; }
.sk-line { border-radius: 8px; background: linear-gradient(90deg, var(--theme-skeleton-base) 25%, var(--theme-skeleton-shine) 50%, var(--theme-skeleton-base) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
.sk-line.lg { height: 24px; width: 70%; }
.sk-line.md { height: 18px; width: 50%; }
.sk-line.sm { height: 14px; width: 40%; }
.sk-aside { height: 400px; border-radius: 20px; background: linear-gradient(90deg, var(--theme-skeleton-base) 25%, var(--theme-skeleton-shine) 50%, var(--theme-skeleton-base) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
@keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }

/* ─── Not found / Empty ───────────────────────────────────────────── */
.not-found { padding: 6rem 1.5rem; text-align: center; }
.not-found h2 { color: var(--theme-text); margin-bottom: 1rem; }
.btn-back { display: inline-block; padding: 0.75rem 1.5rem; background: var(--color-gold); color: var(--color-navy-dark); border-radius: 10px; font-weight: 600; text-decoration: none; }
.empty-tab { padding: 3rem; text-align: center; color: var(--theme-text-muted); }

/* ─── Responsive ───────────────────────────────────────────────────── */
@media (max-width: 900px) {
  .detail-layout { grid-template-columns: 1fr; }
  .booking-widget { position: static; }
  .sk-body { grid-template-columns: 1fr; }
  .inclusion-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .gallery-hero { height: 55vh; }
  .hero-title { font-size: 1.5rem; }
}
</style>
