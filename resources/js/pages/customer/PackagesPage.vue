<template>
  <div class="packages-page">

    <!-- Page Header -->
    <div class="page-header">
      <div class="page-header-bg"></div>
      <div class="page-header-content">
        <nav class="breadcrumb">
          <RouterLink to="/" class="breadcrumb-link">Home</RouterLink>
          <span class="breadcrumb-sep">›</span>
          <span>Packages</span>
        </nav>
        <h1 class="page-title">Tour Packages</h1>
        <p class="page-sub">Discover our curated collection of exclusive Bali & beyond experiences</p>
      </div>
    </div>

    <div class="page-body container">

      <!-- Filter Bar -->
      <div class="filter-bar">
        <!-- Search -->
        <div class="search-box">
          <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search packages..."
            class="search-input"
            @input="debouncedFetch"
          />
          <button v-if="searchQuery" class="search-clear" @click="searchQuery = ''; fetchPackages()">✕</button>
        </div>

        <!-- Category tabs -->
        <div class="category-tabs">
          <button
            class="cat-tab"
            :class="{ active: !activeCategory }"
            @click="setCategory(null)"
          >All</button>
          <button
            v-for="cat in categories"
            :key="cat.id"
            class="cat-tab"
            :class="{ active: activeCategory === cat.slug }"
            @click="setCategory(cat.slug)"
          >
            {{ cat.icon }} {{ cat.name }}
          </button>
        </div>

        <!-- Sort -->
        <div class="sort-box">
          <select v-model="sortBy" @change="fetchPackages" class="sort-select">
            <option value="">Default</option>
            <option value="price_asc">Price: Low → High</option>
            <option value="price_desc">Price: High → Low</option>
          </select>
        </div>
      </div>

      <!-- Result count -->
      <div class="result-info">
        <span v-if="!loading">{{ totalPackages }} packages found</span>
        <span v-else class="result-loading">Loading...</span>
      </div>

      <!-- Package Grid -->
      <div v-if="loading" class="packages-grid">
        <div v-for="n in 6" :key="n" class="skeleton-card" />
      </div>

      <div v-else-if="packages.length === 0" class="empty-state">
        <div class="empty-icon">🌴</div>
        <h3>No packages found</h3>
        <p>Try adjusting your search or category filter</p>
        <button class="btn-outline-gold" @click="resetFilters">Clear Filters</button>
      </div>

      <div v-else class="packages-grid">
        <RouterLink
          v-for="pkg in packages"
          :key="pkg.id"
          :to="`/packages/${pkg.slug}`"
          class="package-card"
        >
          <div class="package-thumb">
            <img v-if="pkg.thumbnail" :src="pkg.thumbnail" :alt="getLocaleName(pkg.name)" class="thumb-img" loading="lazy" />
            <div v-else class="thumb-placeholder"><span>🌴</span></div>
            <div class="thumb-overlay" />
            <span v-if="pkg.category" class="cat-badge">{{ pkg.category.icon }} {{ pkg.category.name }}</span>
            <span class="dur-badge">{{ pkg.duration_label }}</span>
            <span v-if="pkg.is_featured" class="featured-badge">⭐ Featured</span>
          </div>

          <div class="card-body">
            <h3 class="card-name">{{ getLocaleName(pkg.name) }}</h3>
            <p v-if="pkg.tagline" class="card-tagline">{{ getLocaleName(pkg.tagline) }}</p>

            <div class="card-tiers">
              <span v-for="tier in pkg.tiers?.slice(0,3)" :key="tier.id" class="tier-chip">
                {{ tier.name }}
              </span>
            </div>

            <div class="card-footer">
              <div class="price-block">
                <span class="from">From</span>
                <span class="amount">{{ formatPrice(pkg.price_from) }}</span>
                <span class="per">/ person</span>
              </div>
              <span class="view-btn">Lihat →</span>
            </div>
          </div>
        </RouterLink>
      </div>

      <!-- Pagination -->
      <div v-if="lastPage > 1" class="pagination">
        <button class="page-btn" :disabled="currentPage === 1" @click="goToPage(currentPage - 1)">
          ← Prev
        </button>
        <button
          v-for="p in visiblePages"
          :key="p"
          class="page-btn"
          :class="{ active: p === currentPage, ellipsis: p === '...' }"
          :disabled="p === '...'"
          @click="p !== '...' && goToPage(p)"
        >{{ p }}</button>
        <button class="page-btn" :disabled="currentPage === lastPage" @click="goToPage(currentPage + 1)">
          Next →
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import axios from 'axios'

const { locale } = useI18n()
const route  = useRoute()
const router = useRouter()

const packages      = ref([])
const categories    = ref([])
const loading       = ref(true)
const totalPackages = ref(0)
const currentPage   = ref(1)
const lastPage      = ref(1)
const searchQuery   = ref(route.query.search || '')
const activeCategory = ref(route.query.category || null)
const sortBy        = ref(route.query.sort || '')

let debounceTimer = null

const visiblePages = computed(() => {
  const pages = []
  const total = lastPage.value
  const cur   = currentPage.value
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)
  pages.push(1)
  if (cur > 3) pages.push('...')
  for (let i = Math.max(2, cur - 1); i <= Math.min(total - 1, cur + 1); i++) pages.push(i)
  if (cur < total - 2) pages.push('...')
  pages.push(total)
  return pages
})

function getLocaleName(val) {
  if (!val) return ''
  if (typeof val === 'string') return val
  return val[locale.value] || val['en'] || Object.values(val)[0] || ''
}

function formatPrice(price) {
  if (!price) return 'Contact'
  return 'IDR ' + new Intl.NumberFormat('id-ID').format(price)
}

async function fetchCategories() {
  try {
    const res = await axios.get('/api/public/categories')
    categories.value = res.data.data || []
  } catch (e) { /* silent */ }
}

async function fetchPackages() {
  loading.value = true
  try {
    const res = await axios.get('/api/public/packages', {
      params: {
        category: activeCategory.value || undefined,
        search:   searchQuery.value || undefined,
        sort:     sortBy.value || undefined,
        page:     currentPage.value,
        per_page: 12,
      },
    })
    packages.value      = res.data.data || []
    totalPackages.value = res.data.meta?.total || 0
    lastPage.value      = res.data.meta?.last_page || 1
  } catch (e) {
    packages.value = []
  } finally {
    loading.value = false
  }

  // Sync URL
  router.replace({
    query: {
      ...(activeCategory.value && { category: activeCategory.value }),
      ...(searchQuery.value && { search: searchQuery.value }),
      ...(sortBy.value && { sort: sortBy.value }),
      ...(currentPage.value > 1 && { page: currentPage.value }),
    },
  })
}

function debouncedFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    currentPage.value = 1
    fetchPackages()
  }, 400)
}

function setCategory(slug) {
  activeCategory.value = slug
  currentPage.value = 1
  fetchPackages()
}

function goToPage(p) {
  currentPage.value = p
  fetchPackages()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function resetFilters() {
  searchQuery.value   = ''
  activeCategory.value = null
  sortBy.value        = ''
  currentPage.value   = 1
  fetchPackages()
}

onMounted(async () => {
  await fetchCategories()
  await fetchPackages()
})
</script>

<style scoped>
.packages-page { min-height: 100vh; }

/* Header */
.page-header {
  position: relative;
  padding: 8rem 1.5rem 4rem;
  text-align: center;
  overflow: hidden;
}
.page-header-bg {
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(27,58,110,0.3) 0%, var(--theme-hero-overlay) 100%);
}
.page-header::before {
  content: '';
  position: absolute; inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c9a84c' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.page-header-content { position: relative; z-index: 1; }

.breadcrumb {
  display: flex; align-items: center; gap: 0.5rem; justify-content: center;
  font-size: 0.8rem; color: var(--theme-text-secondary); margin-bottom: 1.25rem;
}
.breadcrumb-link { color: var(--color-gold); text-decoration: none; }
.breadcrumb-link:hover { text-decoration: underline; }
.breadcrumb-sep { color: var(--theme-text-muted); }

.page-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 5vw, 3.5rem);
  color: var(--theme-text);
  margin-bottom: 0.75rem;
}
.page-sub { color: var(--theme-text-secondary); font-size: 1rem; }

/* Body */
.page-body { padding-top: 2.5rem; padding-bottom: 4rem; }
.container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }

/* Filter bar */
.filter-bar {
  display: flex;
  gap: 1rem;
  align-items: center;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
  padding: 1.25rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 16px;
}

/* Search */
.search-box {
  position: relative;
  flex: 1;
  min-width: 220px;
}
.search-icon {
  position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%);
  color: var(--theme-text-muted); pointer-events: none;
}
.search-input {
  width: 100%;
  padding: 0.625rem 2.5rem 0.625rem 2.5rem;
  background: var(--theme-input-bg);
  border: 1px solid var(--theme-input-border);
  border-radius: 10px;
  color: var(--theme-input-text);
  font-size: 0.9rem;
  outline: none;
  transition: border-color 0.2s;
}
.search-input::placeholder { color: var(--theme-input-placeholder); }
.search-input:focus { border-color: var(--color-gold); }
.search-clear {
  position: absolute; right: 0.875rem; top: 50%; transform: translateY(-50%);
  background: none; border: none; color: var(--theme-text-muted); cursor: pointer; font-size: 0.8rem;
  padding: 0;
}

/* Category tabs */
.category-tabs {
  display: flex; gap: 0.5rem; flex-wrap: wrap;
}
.cat-tab {
  padding: 0.4rem 0.875rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 20px;
  color: var(--theme-text-secondary);
  font-size: 0.8rem;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}
.cat-tab:hover, .cat-tab.active {
  background: var(--theme-surface-active);
  border-color: var(--color-gold);
  color: var(--color-gold);
}

/* Sort */
.sort-select {
  padding: 0.5rem 0.875rem;
  background: var(--theme-input-bg);
  border: 1px solid var(--theme-input-border);
  border-radius: 10px;
  color: var(--theme-input-text);
  font-size: 0.85rem;
  outline: none;
  cursor: pointer;
  transition: border-color 0.2s;
}
.sort-select:focus { border-color: var(--color-gold); }
.sort-select option { background: var(--theme-bg-2); color: var(--theme-text); }

/* Result info */
.result-info { font-size: 0.85rem; color: var(--theme-text-muted); margin-bottom: 1.5rem; }
.result-loading { animation: pulse 1.5s infinite; }

/* Packages Grid */
.packages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1.5rem;
}

/* Package Card */
.package-card {
  display: flex; flex-direction: column;
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border);
  border-radius: 20px;
  overflow: hidden;
  text-decoration: none;
  transition: all 0.35s;
}
.package-card:hover {
  border-color: var(--theme-border-gold);
  transform: translateY(-6px);
  box-shadow: var(--theme-card-shadow);
}

.package-thumb { position: relative; aspect-ratio: 16/10; overflow: hidden; }
.thumb-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
.package-card:hover .thumb-img { transform: scale(1.05); }
.thumb-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to bottom, transparent 50%, rgba(8,15,40,0.85) 100%);
}
.thumb-placeholder {
  width: 100%; height: 100%;
  background: var(--theme-surface-2);
  display: flex; align-items: center; justify-content: center; font-size: 3rem;
}

.cat-badge, .dur-badge, .featured-badge {
  position: absolute;
  font-size: 0.7rem; font-weight: 600;
  padding: 0.3rem 0.65rem;
  border-radius: 20px;
}
.cat-badge { top: 0.75rem; left: 0.75rem; background: var(--theme-badge-overlay); border: 1px solid var(--theme-border-gold); color: var(--color-gold); }
.dur-badge { top: 0.75rem; right: 0.75rem; background: rgba(201,168,76,0.9); color: var(--color-navy-dark); }
.featured-badge { bottom: 0.75rem; left: 0.75rem; background: rgba(201,168,76,0.15); border: 1px solid rgba(201,168,76,0.4); color: var(--color-gold); }

.card-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; gap: 0.5rem; background: var(--theme-card-bg); }
.card-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--theme-text); line-height: 1.3; }
.card-tagline { font-size: 0.82rem; color: var(--theme-text-secondary); line-height: 1.4; }

.card-tiers { display: flex; gap: 0.4rem; flex-wrap: wrap; }
.tier-chip { font-size: 0.68rem; padding: 0.2rem 0.55rem; background: rgba(201,168,76,0.08); border: 1px solid rgba(201,168,76,0.18); color: var(--color-gold); border-radius: 20px; }

.card-footer {
  display: flex; align-items: center; justify-content: space-between;
  margin-top: auto; padding-top: 0.75rem;
  border-top: 1px solid var(--theme-border);
}
.price-block { display: flex; align-items: baseline; gap: 0.2rem; }
.from  { font-size: 0.68rem; color: var(--theme-text-muted); }
.amount { font-size: 0.95rem; font-weight: 700; color: var(--color-gold); }
.per   { font-size: 0.68rem; color: var(--theme-text-muted); }
.view-btn { font-size: 0.8rem; color: var(--color-gold); font-weight: 600; }

/* Skeleton */
.skeleton-card {
  height: 350px; border-radius: 20px;
  background: linear-gradient(90deg, var(--theme-skeleton-base) 25%, var(--theme-skeleton-shine) 50%, var(--theme-skeleton-base) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}
@keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }
@keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:0.4; } }

/* Empty */
.empty-state {
  text-align: center; padding: 6rem 2rem;
  color: var(--theme-text-muted);
}
.empty-icon { font-size: 3rem; margin-bottom: 1rem; }
.empty-state h3 { color: var(--theme-text); margin-bottom: 0.5rem; font-size: 1.25rem; }
.empty-state p { margin-bottom: 1.5rem; }

/* Pagination */
.pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 3rem; flex-wrap: wrap; }
.page-btn {
  min-width: 40px; height: 40px; padding: 0 0.75rem;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 10px; color: var(--theme-text-secondary);
  font-size: 0.85rem; cursor: pointer; transition: all 0.2s;
}
.page-btn:hover:not(:disabled) { background: var(--theme-surface-active); border-color: var(--color-gold); color: var(--color-gold); }
.page-btn.active { background: var(--color-gold); border-color: var(--color-gold); color: var(--color-navy-dark); font-weight: 700; }
.page-btn:disabled { opacity: 0.4; cursor: not-allowed; }
.page-btn.ellipsis { cursor: default; background: none; border-color: transparent; }

/* Button */
.btn-outline-gold {
  display: inline-flex; align-items: center; gap: 0.5rem;
  padding: 0.625rem 1.5rem;
  border: 1px solid var(--color-gold);
  color: var(--color-gold); border-radius: 50px;
  background: none; cursor: pointer; font-size: 0.875rem; font-weight: 600; transition: all 0.25s;
}
.btn-outline-gold:hover { background: var(--color-gold); color: var(--color-navy-dark); }

@media (max-width: 768px) {
  .filter-bar { flex-direction: column; }
  .search-box { min-width: 100%; }
  .packages-grid { grid-template-columns: 1fr; }
}
</style>
