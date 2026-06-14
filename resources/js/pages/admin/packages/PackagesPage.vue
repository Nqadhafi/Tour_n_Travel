<template>
  <div class="packages-list-page">
    <div class="page-header">
      <div>
        <h2>Package Management</h2>
        <p>Manage all your tour packages, categories, and availability.</p>
      </div>
      <div class="header-actions">
        <RouterLink to="/admin/packages/create" class="btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Create New Package
        </RouterLink>
      </div>
    </div>

    <!-- Filters & Search -->
    <div class="filter-bar">
      <div class="search-box">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" v-model="searchQuery" placeholder="Search by name or slug..." />
      </div>
      <div class="filter-box">
        <select v-model="filterStatus">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <!-- Data Table -->
    <div class="table-card">
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Package Name</th>
              <th>Category</th>
              <th>Base Price</th>
              <th>Featured</th>
              <th>Status</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="text-center py-4">Loading packages...</td>
            </tr>
            <tr v-else-if="!filteredPackages.length">
              <td colspan="6" class="text-center py-4">No packages found.</td>
            </tr>
            <tr v-for="pkg in filteredPackages" :key="pkg.id" v-else>
              <td>
                <div class="pkg-info">
                  <div class="pkg-thumb" :style="pkg.thumbnail ? `background-image: url(/storage/${pkg.thumbnail})` : ''">
                    <span v-if="!pkg.thumbnail">📦</span>
                  </div>
                  <div>
                    <div class="pkg-name">{{ getLocale(pkg.name) }}</div>
                    <div class="pkg-slug">{{ pkg.slug }} • {{ pkg.duration_days }}D{{ pkg.duration_nights ? pkg.duration_nights + 'N' : '' }}</div>
                  </div>
                </div>
              </td>
              <td><span class="cat-badge">{{ getLocale(pkg.category?.name) }}</span></td>
              <td class="gold fw-600">{{ formatIDR(pkg.price_from) }}</td>
              <td>
                <button 
                  class="toggle-btn" 
                  :class="{ active: pkg.is_featured }"
                  @click="toggleFeatured(pkg)"
                >
                  <svg width="18" height="18" viewBox="0 0 24 24" :fill="pkg.is_featured ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </button>
              </td>
              <td>
                <button 
                  class="status-toggle" 
                  :class="{ active: pkg.is_active }"
                  @click="toggleStatus(pkg)"
                >
                  {{ pkg.is_active ? 'Active' : 'Draft' }}
                </button>
              </td>
              <td class="text-right actions-cell">
                <RouterLink :to="`/admin/packages/${pkg.id}/edit`" class="btn-action edit" title="Edit">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </RouterLink>
                <button class="btn-action delete" @click="confirmDelete(pkg.id)" title="Delete">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const packages = ref([])
const loading  = ref(true)

const searchQuery = ref('')
const filterStatus = ref('')

async function fetchPackages() {
  loading.value = true
  try {
    const { data } = await axios.get('/admin/packages')
    packages.value = data.data
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

const filteredPackages = computed(() => {
  return packages.value.filter(p => {
    let matchQuery = true
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase()
      const n = getLocale(p.name).toLowerCase()
      matchQuery = n.includes(q) || p.slug.includes(q)
    }
    let matchStatus = true
    if (filterStatus.value === 'active') matchStatus = p.is_active === true
    if (filterStatus.value === 'inactive') matchStatus = p.is_active === false
    return matchQuery && matchStatus
  })
})

async function toggleStatus(pkg) {
  try {
    const { data } = await axios.patch(`/admin/packages/${pkg.id}/toggle`)
    pkg.is_active = data.is_active
  } catch (error) {
    console.error(error)
  }
}

async function toggleFeatured(pkg) {
  try {
    const { data } = await axios.patch(`/admin/packages/${pkg.id}/featured`)
    pkg.is_featured = data.is_featured
  } catch (error) {
    console.error(error)
  }
}

async function confirmDelete(id) {
  if (!confirm('Are you sure you want to delete this package? This action cannot be undone.')) return
  try {
    await axios.delete(`/admin/packages/${id}`)
    packages.value = packages.value.filter(p => p.id !== id)
  } catch (error) {
    console.error(error)
  }
}

function getLocale(val) {
  if (!val) return '-'
  if (typeof val === 'string') return val
  return val.en || val.id || ''
}

function formatIDR(n) {
  if (!n && n !== 0) return '-'
  return 'Rp ' + new Intl.NumberFormat('id-ID').format(n)
}

onMounted(fetchPackages)
</script>

<style scoped>
.page-header {
  display: flex; justify-content: space-between; align-items: flex-start;
  margin-bottom: 2rem;
}
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--theme-text); margin-bottom: 0.25rem; }
.page-header p { color: var(--theme-text-secondary); font-size: 0.9rem; }

.btn-primary {
  display: inline-flex; align-items: center; gap: 0.5rem;
  background: var(--color-gold); color: var(--color-navy-dark);
  padding: 0.75rem 1.25rem; border-radius: 10px;
  font-weight: 700; text-decoration: none; font-size: 0.9rem;
  transition: transform 0.2s;
}
.btn-primary:hover { transform: translateY(-2px); }

/* Filters */
.filter-bar {
  display: flex; gap: 1rem; margin-bottom: 1.5rem;
}
.search-box {
  flex: 1; position: relative;
}
.search-box svg {
  position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);
  color: var(--theme-text-muted);
}
.search-box input {
  width: 100%; padding: 0.75rem 1rem 0.75rem 2.75rem;
  background: var(--theme-input-bg); border: 1px solid var(--theme-border);
  color: var(--theme-text); border-radius: 10px; font-size: 0.9rem;
}
.search-box input:focus { outline: none; border-color: var(--color-gold); }

.filter-box select {
  padding: 0.75rem 2.5rem 0.75rem 1rem;
  background: var(--theme-input-bg); border: 1px solid var(--theme-border);
  color: var(--theme-text); border-radius: 10px; font-size: 0.9rem;
  appearance: none; cursor: pointer;
}

/* Table */
.table-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 16px; overflow: hidden;
}
.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
.admin-table th { padding: 1rem 1.5rem; text-align: left; border-bottom: 1px solid var(--theme-border-strong); color: var(--theme-text-muted); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; white-space: nowrap; }
.admin-table td { padding: 1rem 1.5rem; border-bottom: 1px solid var(--theme-border); color: var(--theme-text-secondary); vertical-align: middle; }
.admin-table tbody tr:hover { background: var(--theme-surface-active); }

.pkg-info { display: flex; align-items: center; gap: 1rem; }
.pkg-thumb {
  width: 48px; height: 48px; border-radius: 8px;
  background-color: var(--theme-surface-2); background-size: cover; background-position: center;
  display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;
}
.pkg-name { color: var(--theme-text); font-weight: 600; margin-bottom: 0.2rem; }
.pkg-slug { font-size: 0.75rem; color: var(--theme-text-muted); }

.cat-badge { padding: 0.3rem 0.6rem; background: var(--theme-surface-2); border-radius: 6px; font-size: 0.75rem; color: var(--theme-text-secondary); }

.gold { color: var(--color-gold) !important; }
.fw-600 { font-weight: 600; }
.text-center { text-align: center; }
.text-right { text-align: right; }
.py-4 { padding: 2rem !important; }

/* Toggles */
.toggle-btn {
  background: none; border: none; color: var(--theme-text-muted);
  cursor: pointer; padding: 0.25rem; border-radius: 50%; transition: all 0.2s;
}
.toggle-btn.active { color: var(--color-gold); }
.toggle-btn:hover { background: var(--theme-surface-2); }

.status-toggle {
  padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
  border: 1px solid var(--theme-border); background: var(--theme-surface-2); color: var(--theme-text-muted);
  cursor: pointer; transition: all 0.2s;
}
.status-toggle.active {
  background: rgba(52,211,153,0.15); color: var(--color-success); border-color: transparent;
}

/* Actions */
.actions-cell { display: flex; justify-content: flex-end; gap: 0.5rem; }
.btn-action {
  width: 32px; height: 32px; border-radius: 8px;
  display: inline-flex; align-items: center; justify-content: center;
  border: none; cursor: pointer; transition: all 0.2s;
  background: var(--theme-surface-2); color: var(--theme-text-secondary); text-decoration: none;
}
.btn-action:hover { background: var(--theme-surface-active); color: var(--theme-text); }
.btn-action.edit:hover { color: var(--color-gold); }
.btn-action.delete:hover { background: rgba(248,113,113,0.15); color: var(--color-error); }
</style>
