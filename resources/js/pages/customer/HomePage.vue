<template>
  <div class="home-page">

    <!-- ═══ HERO SECTION ═══════════════════════════════════════════ -->
    <section class="hero">
      <div class="hero-bg">
        <img
          v-if="settings?.hero_image"
          :src="settings.hero_image"
          alt="Bali"
          class="hero-img"
          loading="eager"
        />
        <div class="hero-overlay" />
        <div class="hero-particles" />
      </div>

      <div class="hero-content">
        <div class="hero-badge">
          <span class="badge-dot"></span>
          <span>Private &amp; Exclusive Bali Experience</span>
        </div>

        <h1 class="hero-title">
          <span class="hero-title-line">Discover</span>
          <span class="hero-title-highlight">{{ settings?.app_name || 'Putra Tour' }}</span>
          <span class="hero-title-line">Bali &amp; Beyond</span>
        </h1>

        <p class="hero-sub">
          {{ settings?.app_tagline || 'Luxury Private Tours Crafted for the Discerning Traveler' }}
        </p>

        <div class="hero-cta">
          <RouterLink to="/packages" class="btn-hero-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Explore Packages
          </RouterLink>
          <a
            v-if="settings?.contact_whatsapp"
            :href="`https://wa.me/${settings.contact_whatsapp}?text=Halo, saya tertarik dengan paket tour Anda`"
            target="_blank"
            class="btn-hero-secondary"
          >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Chat WhatsApp
          </a>
        </div>

        <!-- Stats bar -->
        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-num">500+</span>
            <span class="stat-label">Happy Guests</span>
          </div>
          <div class="stat-divider" />
          <div class="stat-item">
            <span class="stat-num">50+</span>
            <span class="stat-label">Destinations</span>
          </div>
          <div class="stat-divider" />
          <div class="stat-item">
            <span class="stat-num">5★</span>
            <span class="stat-label">Avg Rating</span>
          </div>
          <div class="stat-divider" />
          <div class="stat-item">
            <span class="stat-num">10+</span>
            <span class="stat-label">Years Exp.</span>
          </div>
        </div>
      </div>

      <!-- Scroll indicator -->
      <div class="scroll-indicator">
        <div class="scroll-mouse"><div class="scroll-wheel" /></div>
        <span>Scroll</span>
      </div>
    </section>

    <!-- ═══ CATEGORIES ══════════════════════════════════════════════ -->
    <section class="section categories-section">
      <div class="container">
        <div class="section-header">
          <span class="section-label">Our Collections</span>
          <h2 class="section-title">Tour Categories</h2>
          <p class="section-sub">From romantic honeymoons to thrilling adventures — every journey curated with care</p>
        </div>

        <div v-if="categoriesLoading" class="skeleton-grid">
          <div v-for="n in 6" :key="n" class="skeleton-card category-skeleton" />
        </div>

        <div v-else class="categories-grid">
          <RouterLink
            v-for="cat in categories"
            :key="cat.id"
            :to="`/packages?category=${cat.slug}`"
            class="category-card"
          >
            <div class="category-icon-wrap">
              <img v-if="cat.image" :src="cat.image" :alt="cat.name" class="category-img" />
              <span v-else class="category-icon">{{ cat.icon || '🌴' }}</span>
            </div>
            <span class="category-name">{{ cat.name }}</span>
            <span class="category-count">{{ cat.packages_count }} packages</span>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- ═══ FEATURED PACKAGES ═══════════════════════════════════════ -->
    <section class="section featured-section">
      <div class="container">
        <div class="section-header">
          <span class="section-label">✦ Handpicked for You</span>
          <h2 class="section-title">Featured Packages</h2>
          <p class="section-sub">Exclusive experiences designed for discerning travelers</p>
        </div>

        <div v-if="packagesLoading" class="skeleton-grid">
          <div v-for="n in 3" :key="n" class="skeleton-card package-skeleton" />
        </div>

        <div v-else-if="featuredPackages.length === 0" class="empty-state">
          <p>No packages available yet. Check back soon!</p>
        </div>

        <div v-else class="packages-grid">
          <RouterLink
            v-for="pkg in featuredPackages"
            :key="pkg.id"
            :to="`/packages/${pkg.slug}`"
            class="package-card"
          >
            <div class="package-thumb">
              <img
                v-if="pkg.thumbnail"
                :src="pkg.thumbnail"
                :alt="pkg.name"
                class="package-thumb-img"
                loading="lazy"
              />
              <div v-else class="package-thumb-placeholder">
                <span>🌴</span>
              </div>
              <div class="package-thumb-overlay" />

              <!-- Category badge -->
              <span v-if="pkg.category" class="package-category-badge">
                {{ pkg.category.icon }} {{ pkg.category.name }}
              </span>

              <!-- Duration badge -->
              <span class="package-duration-badge">{{ pkg.duration_label }}</span>
            </div>

            <div class="package-body">
              <h3 class="package-name">{{ getLocaleName(pkg.name) }}</h3>
              <p v-if="pkg.tagline" class="package-tagline">{{ getLocaleName(pkg.tagline) }}</p>

              <div class="package-tiers">
                <div
                  v-for="tier in pkg.tiers?.slice(0,2)"
                  :key="tier.id"
                  class="tier-chip"
                >
                  {{ tier.name }}
                </div>
              </div>

              <div class="package-footer">
                <div class="package-price">
                  <span class="price-from">From</span>
                  <span class="price-amount">{{ formatPrice(pkg.price_from) }}</span>
                  <span class="price-per">/ person</span>
                </div>
                <span class="package-cta">View Details →</span>
              </div>
            </div>
          </RouterLink>
        </div>

        <div class="section-cta">
          <RouterLink to="/packages" class="btn-outline-gold">
            View All Packages
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- ═══ WHY CHOOSE US ═══════════════════════════════════════════ -->
    <section class="section why-section">
      <div class="container">
        <div class="section-header">
          <span class="section-label">Why Putra Tour</span>
          <h2 class="section-title">The Private Tour Difference</h2>
        </div>
        <div class="why-grid">
          <div class="why-card" v-for="(item, i) in whyItems" :key="i">
            <div class="why-icon">{{ item.icon }}</div>
            <h3 class="why-title">{{ item.title }}</h3>
            <p class="why-desc">{{ item.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ CTA SECTION ══════════════════════════════════════════════ -->
    <section class="cta-section">
      <div class="container cta-inner">
        <div class="cta-text">
          <h2>Ready to Create Memories?</h2>
          <p>Let us craft your perfect Bali journey — exclusive, private, and unforgettable</p>
        </div>
        <div class="cta-actions">
          <RouterLink to="/packages" class="btn-hero-primary">Browse Packages</RouterLink>
          <RouterLink to="/track" class="btn-hero-secondary">Track My Order</RouterLink>
        </div>
      </div>
    </section>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useUiStore } from '@/stores/ui'
import { storeToRefs } from 'pinia'
import axios from 'axios'

const { locale } = useI18n()
const uiStore = useUiStore()
const { siteSettings: settings } = storeToRefs(uiStore)

const categories      = ref([])
const featuredPackages = ref([])
const categoriesLoading = ref(true)
const packagesLoading   = ref(true)

const whyItems = [
  { icon: '👑', title: 'Fully Private',    desc: 'Your trip, your group — no strangers, no compromises. Pure privacy.' },
  { icon: '✈️', title: 'Airport to Airport', desc: 'Seamless transfers from the moment you land until your departure.' },
  { icon: '🌟', title: 'Luxury Fleet',     desc: 'Premium vehicles — from executive cars to luxury coaches.' },
  { icon: '📱', title: 'Flexible Plans',   desc: 'Customize every detail — itinerary, meals, accommodations, timing.' },
  { icon: '🗣️', title: 'Expert Guides',    desc: 'Knowledgeable local guides fluent in multiple languages.' },
  { icon: '🛡️', title: 'Fully Insured',    desc: 'Complete travel insurance and 24/7 support throughout your journey.' },
]

function getLocaleName(val) {
  if (!val) return ''
  if (typeof val === 'string') return val
  return val[locale.value] || val['en'] || Object.values(val)[0] || ''
}

function formatPrice(price) {
  if (!price) return 'Contact Us'
  return 'IDR ' + new Intl.NumberFormat('id-ID').format(price)
}

async function fetchData() {
  try {
    const [catRes, pkgRes] = await Promise.all([
      axios.get('/api/public/categories'),
      axios.get('/api/public/packages/featured'),
    ])
    categories.value      = catRes.data.data || []
    featuredPackages.value = pkgRes.data.data || []
  } catch (e) {
    console.error('Failed to load homepage data', e)
  } finally {
    categoriesLoading.value = false
    packagesLoading.value   = false
  }
}

onMounted(fetchData)
</script>

<style scoped>
/* ─── Hero ──────────────────────────────────────────────────────── */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.hero-bg {
  position: absolute;
  inset: 0;
  z-index: 0;
}

.hero-img {
  width: 100%; height: 100%;
  object-fit: cover;
  transform: scale(1.05);
  animation: heroZoom 20s ease-in-out infinite alternate;
}

@keyframes heroZoom {
  from { transform: scale(1.05); }
  to   { transform: scale(1.12); }
}

.hero-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(
    135deg,
    var(--theme-hero-overlay) 0%,
    rgba(27, 58, 110, 0.55) 50%,
    var(--theme-hero-overlay) 100%
  );
}

/* Particle effect */
.hero-particles {
  position: absolute; inset: 0;
  background-image:
    radial-gradient(circle at 20% 50%, rgba(201,168,76,0.05) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(201,168,76,0.04) 0%, transparent 40%);
}

.hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
  padding: 8rem 1.5rem 6rem;
  max-width: 900px;
  width: 100%;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: rgba(201,168,76,0.12);
  border: 1px solid rgba(201,168,76,0.3);
  border-radius: 50px;
  padding: 0.4rem 1rem;
  font-size: 0.8rem;
  letter-spacing: 0.1em;
  color: var(--color-gold);
  text-transform: uppercase;
  margin-bottom: 2rem;
  animation: fadeInDown 0.8s ease;
}

.badge-dot {
  width: 6px; height: 6px;
  background: var(--color-gold);
  border-radius: 50%;
  animation: pulse 2s ease-in-out infinite;
}

.hero-title {
  display: flex;
  flex-direction: column;
  gap: 0.15em;
  font-family: 'Playfair Display', serif;
  font-size: clamp(2.5rem, 6vw, 5rem);
  font-weight: 700;
  line-height: 1.15;
  margin-bottom: 1.5rem;
  animation: fadeInUp 0.9s ease 0.1s both;
}

.hero-title-line { color: var(--theme-text); }
.hero-title-highlight {
  background: linear-gradient(135deg, var(--color-gold) 0%, #e8c96a 50%, var(--color-gold) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-sub {
  font-size: clamp(1rem, 2vw, 1.2rem);
  color: var(--theme-text-secondary);
  margin-bottom: 2.5rem;
  line-height: 1.6;
  animation: fadeInUp 0.9s ease 0.2s both;
}

.hero-cta {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 3.5rem;
  animation: fadeInUp 0.9s ease 0.3s both;
}

.btn-hero-primary {
  display: inline-flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 2rem;
  background: linear-gradient(135deg, var(--color-gold) 0%, #b8921e 100%);
  color: var(--color-navy-dark);
  font-weight: 700;
  font-size: 0.95rem;
  border-radius: 50px;
  text-decoration: none;
  transition: all 0.3s;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
}
.btn-hero-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(201,168,76,0.5);
}

.btn-hero-secondary {
  display: inline-flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 2rem;
  background: var(--theme-surface);
  backdrop-filter: blur(10px);
  border: 1px solid var(--theme-border-strong);
  color: var(--theme-text);
  font-weight: 600;
  font-size: 0.95rem;
  border-radius: 50px;
  text-decoration: none;
  transition: all 0.3s;
}
.btn-hero-secondary:hover {
  background: var(--theme-surface-hover);
  border-color: var(--theme-border-strong);
  transform: translateY(-2px);
}

/* Stats */
.hero-stats {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0;
  background: var(--theme-stat-bg);
  backdrop-filter: blur(20px);
  border: 1px solid var(--theme-border-gold);
  border-radius: 16px;
  padding: 1.25rem 2rem;
  animation: fadeInUp 0.9s ease 0.4s both;
  flex-wrap: wrap;
  gap: 1rem;
}

.stat-item { text-align: center; flex: 1; min-width: 70px; }
.stat-num  { display: block; font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--color-gold); }
.stat-label { font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--theme-text-muted); }
.stat-divider { width: 1px; height: 36px; background: var(--theme-border-gold); flex-shrink: 0; }

/* Scroll indicator */
.scroll-indicator {
  position: absolute;
  bottom: 2rem; left: 50%;
  transform: translateX(-50%);
  display: flex; flex-direction: column; align-items: center; gap: 0.5rem;
  color: var(--theme-text-muted);
  font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;
  animation: fadeIn 1s ease 1s both;
}
.scroll-mouse {
  width: 22px; height: 36px;
  border: 2px solid var(--theme-border-strong);
  border-radius: 11px;
  display: flex; align-items: flex-start; justify-content: center;
  padding-top: 6px;
}
.scroll-wheel {
  width: 4px; height: 8px;
  background: var(--color-gold);
  border-radius: 2px;
  animation: scrollAnim 2s ease-in-out infinite;
}
@keyframes scrollAnim {
  0%   { opacity: 1; transform: translateY(0); }
  100% { opacity: 0; transform: translateY(12px); }
}

/* ─── Sections ──────────────────────────────────────────────────── */
.section { padding: 5rem 0; }

.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.section-header {
  text-align: center;
  margin-bottom: 3.5rem;
}

.section-label {
  display: inline-block;
  font-size: 0.75rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--color-gold);
  margin-bottom: 0.75rem;
}

.section-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.75rem, 3vw, 2.5rem);
  color: var(--theme-text);
  margin-bottom: 0.75rem;
}

.section-sub {
  font-size: 1rem;
  color: var(--theme-text-secondary);
  max-width: 520px;
  margin: 0 auto;
  line-height: 1.6;
}

/* ─── Categories ──────────────────────────────────────────────── */
.categories-section { background: var(--theme-section-alt); }

.categories-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
}

.category-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.75rem;
  padding: 1.75rem 1rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 16px;
  text-decoration: none;
  transition: all 0.3s;
  cursor: pointer;
  text-align: center;
}
.category-card:hover {
  background: var(--theme-surface-active);
  border-color: var(--theme-border-gold);
  transform: translateY(-4px);
}

.category-icon-wrap {
  width: 56px; height: 56px;
  background: var(--theme-surface-active);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  overflow: hidden;
  font-size: 1.5rem;
}
.category-img { width: 100%; height: 100%; object-fit: cover; }
.category-icon { font-size: 1.6rem; }
.category-name { font-size: 0.9rem; font-weight: 600; color: var(--theme-text); }
.category-count { font-size: 0.75rem; color: var(--color-gold); }

/* ─── Package Cards ─────────────────────────────────────────────── */
.packages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
}

.package-card {
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border);
  border-radius: 20px;
  overflow: hidden;
  text-decoration: none;
  transition: all 0.35s;
  display: flex;
  flex-direction: column;
}
.package-card:hover {
  border-color: var(--theme-border-gold);
  transform: translateY(-6px);
  box-shadow: var(--theme-card-shadow);
}

.package-thumb {
  position: relative;
  aspect-ratio: 16/10;
  overflow: hidden;
}
.package-thumb-img {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform 0.5s;
}
.package-card:hover .package-thumb-img { transform: scale(1.05); }
.package-thumb-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to bottom, transparent 40%, rgba(8,15,40,0.9) 100%);
}
.package-thumb-placeholder {
  width: 100%; height: 100%;
  background: var(--theme-surface-2);
  display: flex; align-items: center; justify-content: center;
  font-size: 3rem;
}

.package-category-badge {
  position: absolute;
  top: 0.75rem; left: 0.75rem;
  background: var(--theme-badge-overlay);
  backdrop-filter: blur(8px);
  border: 1px solid var(--theme-border-gold);
  color: var(--color-gold);
  font-size: 0.72rem;
  padding: 0.3rem 0.7rem;
  border-radius: 20px;
  letter-spacing: 0.05em;
}

.package-duration-badge {
  position: absolute;
  top: 0.75rem; right: 0.75rem;
  background: rgba(201,168,76,0.9);
  color: var(--color-navy-dark);
  font-size: 0.72rem;
  font-weight: 700;
  padding: 0.3rem 0.7rem;
  border-radius: 20px;
}

.package-body {
  padding: 1.25rem;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  background: var(--theme-card-bg);
}

.package-name {
  font-family: 'Playfair Display', serif;
  font-size: 1.1rem;
  color: var(--theme-text);
  line-height: 1.3;
}

.package-tagline { font-size: 0.85rem; color: var(--theme-text-secondary); line-height: 1.4; }

.package-tiers { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-top: 0.25rem; }
.tier-chip {
  font-size: 0.7rem;
  padding: 0.25rem 0.6rem;
  background: rgba(201,168,76,0.1);
  border: 1px solid rgba(201,168,76,0.2);
  color: var(--color-gold);
  border-radius: 20px;
}

.package-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: auto;
  padding-top: 0.75rem;
  border-top: 1px solid var(--theme-border);
}

.package-price { display: flex; align-items: baseline; gap: 0.25rem; }
.price-from  { font-size: 0.7rem; color: var(--theme-text-muted); }
.price-amount { font-size: 1rem; font-weight: 700; color: var(--color-gold); }
.price-per   { font-size: 0.7rem; color: var(--theme-text-muted); }

.package-cta { font-size: 0.8rem; color: var(--color-gold); font-weight: 600; transition: gap 0.2s; }
.package-card:hover .package-cta { letter-spacing: 0.05em; }

/* ─── Why Section ───────────────────────────────────────────────── */
.why-section {
  background: var(--theme-section-alt);
}

.why-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}

.why-card {
  padding: 2rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 16px;
  transition: all 0.3s;
}
.why-card:hover { border-color: var(--theme-border-gold); background: var(--theme-surface-active); transform: translateY(-3px); }
.why-icon  { font-size: 2rem; margin-bottom: 1rem; }
.why-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--theme-text); margin-bottom: 0.5rem; }
.why-desc  { font-size: 0.875rem; color: var(--theme-text-secondary); line-height: 1.6; }

/* ─── CTA Section ───────────────────────────────────────────────── */
.cta-section {
  padding: 5rem 1.5rem;
  background: linear-gradient(135deg, var(--color-navy) 0%, var(--color-navy-dark) 100%);
  border-top: 1px solid var(--theme-border-gold);
}
.cta-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
  flex-wrap: wrap;
}
.cta-text h2 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.5rem, 3vw, 2rem);
  color: var(--color-cream);
  margin-bottom: 0.5rem;
}
.cta-text p { color: rgba(247,244,239,0.6); }
.cta-actions { display: flex; gap: 1rem; flex-wrap: wrap; }

/* ─── Btn ────────────────────────────────────────────────────────── */
.btn-outline-gold {
  display: inline-flex; align-items: center; gap: 0.5rem;
  padding: 0.75rem 1.75rem;
  border: 1px solid var(--color-gold);
  color: var(--color-gold);
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
  transition: all 0.3s;
}
.btn-outline-gold:hover { background: var(--color-gold); color: var(--color-navy-dark); transform: translateY(-2px); }

.section-cta { text-align: center; margin-top: 2.5rem; }

/* ─── Skeletons ─────────────────────────────────────────────────── */
.skeleton-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 1rem;
}
.skeleton-card {
  border-radius: 16px;
  background: linear-gradient(90deg, var(--theme-skeleton-base) 25%, var(--theme-skeleton-shine) 50%, var(--theme-skeleton-base) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}
.category-skeleton { height: 140px; }
.package-skeleton   { height: 350px; }

@keyframes shimmer {
  from { background-position: 200% 0; }
  to   { background-position: -200% 0; }
}

/* ─── Animations ────────────────────────────────────────────────── */
@keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeInUp   { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeIn     { from { opacity: 0; } to { opacity: 1; } }
@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }

/* ─── Empty state ───────────────────────────────────────────────── */
.empty-state { text-align: center; padding: 4rem; color: var(--theme-text-muted); }

/* ─── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
  .hero-stats { padding: 1rem; gap: 0.75rem; }
  .stat-num { font-size: 1.2rem; }
  .packages-grid { grid-template-columns: 1fr; }
  .cta-inner { flex-direction: column; text-align: center; }
  .stat-divider { display: none; }
}
</style>
