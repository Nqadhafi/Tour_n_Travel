<template>
  <div class="dashboard-page">
    <div class="dash-header">
      <h2>Welcome Back, {{ auth.user?.name || 'Admin' }}</h2>
      <p>Here's what's happening with your tours today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon bg-gold">💰</div>
        <div class="stat-info">
          <span class="stat-label">Total Revenue</span>
          <span class="stat-value" v-if="!loading">{{ formatIDR(stats.total_revenue) }}</span>
          <div class="sk-text" v-else></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon bg-amber">⏳</div>
        <div class="stat-info">
          <span class="stat-label">Pending Bookings</span>
          <span class="stat-value" v-if="!loading">{{ stats.pending_bookings }}</span>
          <div class="sk-text" v-else></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon bg-blue">🛬</div>
        <div class="stat-info">
          <span class="stat-label">Arrivals Today</span>
          <span class="stat-value" v-if="!loading">{{ stats.arrivals_today }}</span>
          <div class="sk-text" v-else></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon bg-green">📦</div>
        <div class="stat-info">
          <span class="stat-label">Active Packages</span>
          <span class="stat-value" v-if="!loading">{{ stats.active_packages }}</span>
          <div class="sk-text" v-else></div>
        </div>
      </div>
    </div>

    <div class="dash-grid">
      <!-- Recent Bookings Table -->
      <div class="dash-card">
        <div class="card-header">
          <h3>Recent Bookings</h3>
          <RouterLink to="/admin/bookings" class="view-all">View All</RouterLink>
        </div>
        
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Package</th>
                <th>Status</th>
                <th>Amount</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="loading">
                <td colspan="6" class="text-center py-4 text-muted">Loading...</td>
              </tr>
              <tr v-else-if="!recent.length">
                <td colspan="6" class="text-center py-4 text-muted">No recent bookings.</td>
              </tr>
              <tr v-for="order in recent" :key="order.id" v-else>
                <td><RouterLink :to="`/admin/bookings/${order.id}`" class="order-link">{{ order.order_code }}</RouterLink></td>
                <td class="fw-500">{{ order.customer_name }}</td>
                <td class="text-muted text-sm truncate-max">{{ order.package_names }}</td>
                <td>
                  <span :class="['status-chip', `status-${order.status}`]">{{ order.status }}</span>
                </td>
                <td class="fw-600 gold">{{ formatIDR(order.total_amount) }}</td>
                <td class="text-sm text-muted">{{ order.created_at }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const auth = useAuthStore()

const loading = ref(true)
const stats   = ref({
  total_revenue: 0,
  pending_bookings: 0,
  arrivals_today: 0,
  active_packages: 0
})
const recent  = ref([])

function formatIDR(n) {
  if (!n && n !== 0) return '-'
  return 'Rp ' + new Intl.NumberFormat('id-ID').format(n)
}

async function fetchDashboard() {
  loading.value = true
  try {
    const [resStats, resRecent] = await Promise.all([
      axios.get('/admin/dashboard/stats'),
      axios.get('/admin/dashboard/recent')
    ])
    stats.value  = resStats.data.data
    recent.value = resRecent.data.data
  } catch (error) {
    console.error('Failed to load dashboard data', error)
  } finally {
    loading.value = false
  }
}

onMounted(fetchDashboard)
</script>

<style scoped>
.dash-header { margin-bottom: 2rem; }
.dash-header h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--theme-text); margin-bottom: 0.25rem; }
.dash-header p  { color: var(--theme-text-secondary); font-size: 0.9rem; }

/* Stats */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.25rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border);
  border-radius: 16px; padding: 1.5rem;
  display: flex; align-items: center; gap: 1.25rem;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: transform 0.2s;
}
.stat-card:hover { transform: translateY(-3px); border-color: var(--theme-border-gold); }

.stat-icon {
  width: 54px; height: 54px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.5rem; flex-shrink: 0;
}
.bg-gold  { background: rgba(201,168,76,0.15); color: var(--color-gold); }
.bg-amber { background: rgba(251,191,36,0.15); color: var(--color-warning); }
.bg-blue  { background: rgba(96,165,250,0.15); color: var(--color-confirmed); }
.bg-green { background: rgba(52,211,153,0.15); color: var(--color-success); }

.stat-info { display: flex; flex-direction: column; gap: 0.25rem; }
.stat-label { font-size: 0.8rem; font-weight: 600; color: var(--theme-text-muted); text-transform: uppercase; letter-spacing: 0.05em; }
.stat-value { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--theme-text); }

.sk-text { width: 80px; height: 28px; background: var(--theme-skeleton-base); border-radius: 6px; animation: pulse 1.5s infinite; }

/* Grid */
.dash-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }

.dash-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 16px; padding: 1.5rem;
}
.card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; }
.card-header h3 { font-size: 1.1rem; color: var(--theme-text); }
.view-all { font-size: 0.85rem; color: var(--color-gold); text-decoration: none; font-weight: 600; }
.view-all:hover { text-decoration: underline; }

/* Table */
.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem; }
.admin-table th { padding: 1rem 0.75rem; border-bottom: 1px solid var(--theme-border-strong); color: var(--theme-text-muted); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; }
.admin-table td { padding: 1rem 0.75rem; border-bottom: 1px solid var(--theme-border); color: var(--theme-text-secondary); vertical-align: middle; }
.admin-table tbody tr:hover { background: var(--theme-surface-active); }

.order-link { color: var(--theme-text); font-weight: 700; text-decoration: none; font-family: 'Playfair Display', serif; font-size: 0.95rem; }
.order-link:hover { color: var(--color-gold); }

.status-chip { padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: capitalize; }
.status-pending    { background: rgba(251,191,36,0.15); color: var(--color-pending); }
.status-confirmed  { background: rgba(96,165,250,0.15); color: var(--color-confirmed); }
.status-processing { background: rgba(167,139,250,0.15); color: var(--color-processing); }
.status-completed  { background: rgba(52,211,153,0.15); color: var(--color-completed); }
.status-cancelled  { background: rgba(248,113,113,0.15); color: var(--color-cancelled); }

.fw-500 { font-weight: 500; color: var(--theme-text) !important; }
.fw-600 { font-weight: 600; }
.gold { color: var(--color-gold) !important; }
.text-muted { color: var(--theme-text-muted) !important; }
.text-sm { font-size: 0.8rem; }
.py-4 { padding: 2rem !important; }
.text-center { text-align: center; }

.truncate-max { max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; vertical-align: middle; }

@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
</style>
