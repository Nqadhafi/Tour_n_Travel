<template>
  <div class="track-detail-page">
    <div class="container">

      <!-- Loading -->
      <div v-if="loading" class="loading-state">
        <div class="sk-card"></div>
      </div>

      <!-- Not Found -->
      <div v-else-if="!order" class="not-found">
        <div class="nf-icon">🔍</div>
        <h2>Booking Not Found</h2>
        <p>No booking was found with PIN <strong>{{ $route.params.pin }}</strong>.<br>Please check your PIN and try again.</p>
        <RouterLink to="/track" class="btn-retry">Try Again</RouterLink>
      </div>

      <!-- Order Detail -->
      <div v-else>

        <!-- Header -->
        <div class="detail-header">
          <RouterLink to="/track" class="back-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Track Another
          </RouterLink>
          <div class="header-info">
            <div class="order-code">{{ order.order_code }}</div>
            <div class="order-date">Booked on {{ order.created_at }}</div>
          </div>
          <div
            :class="['status-badge', `badge-${order.status}`]"
          >{{ order.status_badge?.label || order.status }}</div>
        </div>

        <!-- Status Timeline -->
        <div class="status-timeline">
          <div
            v-for="(s, i) in statusSteps"
            :key="s.key"
            :class="['timeline-step', { done: isStepDone(s.key), active: isStepActive(s.key) }]"
          >
            <div class="tl-icon">
              <span v-if="isStepDone(s.key)">✓</span>
              <span v-else>{{ i + 1 }}</span>
            </div>
            <div class="tl-info">
              <span class="tl-label">{{ s.label }}</span>
              <span class="tl-date" v-if="getStepDate(s.key)">{{ getStepDate(s.key) }}</span>
            </div>
            <div class="tl-line" v-if="i < statusSteps.length - 1" :class="{ filled: isStepDone(s.key) }"></div>
          </div>
        </div>

        <div class="detail-grid">

          <!-- Left: Order Items + Info -->
          <div class="detail-main">

            <!-- Booked Items -->
            <div class="section-card">
              <h3 class="section-title">📦 Booked Packages</h3>
              <div class="item-list">
                <div v-for="item in order.items" :key="item.id" class="order-item">
                  <div class="item-info">
                    <span class="item-name">{{ getLocale(item.package_name) }}</span>
                    <span class="item-tier">{{ item.tier_name }}</span>
                    <div class="item-meta">
                      <span v-if="item.travel_date">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ formatDate(item.travel_date) }}
                      </span>
                      <span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        {{ item.pax_count }} person{{ item.pax_count > 1 ? 's' : '' }}
                      </span>
                      <span v-if="item.duration_label">{{ item.duration_label }}</span>
                    </div>
                  </div>
                  <div class="item-price">{{ formatIDR(item.subtotal) }}</div>
                </div>
              </div>
            </div>

            <!-- Guest Info -->
            <div class="section-card">
              <h3 class="section-title">👤 Guest Information</h3>
              <div class="info-grid">
                <div class="info-row">
                  <span class="info-label">Name</span>
                  <span class="info-val">{{ order.customer_name }}</span>
                </div>
                <div class="info-row">
                  <span class="info-label">WhatsApp</span>
                  <span class="info-val">{{ order.customer_phone }}</span>
                </div>
                <div class="info-row" v-if="order.arrival_date">
                  <span class="info-label">Arrival Date</span>
                  <span class="info-val">{{ formatDate(order.arrival_date) }}</span>
                </div>
                <div class="info-row" v-if="order.hotel_name">
                  <span class="info-label">Hotel / Villa</span>
                  <span class="info-val">{{ order.hotel_name }}</span>
                </div>
              </div>
            </div>

            <!-- Payment History -->
            <div class="section-card" v-if="order.payments?.length">
              <h3 class="section-title">💳 Payment History</h3>
              <div class="payment-list">
                <div v-for="pay in order.payments" :key="pay.id" class="payment-row">
                  <div class="pay-info">
                    <span class="pay-type">{{ pay.type === 'dp' ? 'Down Payment' : 'Full Payment' }}</span>
                    <span class="pay-date">{{ pay.paid_at || '—' }}</span>
                    <span :class="['pay-status', `pstatus-${pay.status}`]">{{ pay.status }}</span>
                  </div>
                  <span class="pay-amount">{{ formatIDR(pay.amount) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Invoice Summary -->
          <div class="invoice-card">
            <h3 class="invoice-title">🧾 Invoice Summary</h3>

            <div class="invoice-pin">
              <span class="pin-label">Tracking PIN</span>
              <span class="pin-val">{{ order.tracking_pin }}</span>
            </div>

            <div class="invoice-rows">
              <div class="inv-row">
                <span>Subtotal</span>
                <span>{{ formatIDR(order.subtotal) }}</span>
              </div>
              <div class="inv-row" v-if="order.payment_type === 'dp'">
                <span>DP ({{ order.dp_percentage }}%)</span>
                <span>{{ formatIDR(order.dp_amount) }}</span>
              </div>
              <div class="inv-row total">
                <span>Total</span>
                <span class="gold">{{ formatIDR(order.total_amount) }}</span>
              </div>
              <div class="inv-row paid">
                <span>Paid</span>
                <span class="green">{{ formatIDR(order.paid_amount) }}</span>
              </div>
              <div class="inv-row remaining" v-if="order.remaining > 0">
                <span>Remaining</span>
                <span class="amber">{{ formatIDR(order.remaining) }}</span>
              </div>
            </div>

            <div :class="['payment-status-chip', `pchip-${order.payment_status}`]">
              {{ paymentStatusLabel }}
            </div>

            <!-- Pay Now button (if unpaid) -->
            <div v-if="order.payment_status === 'unpaid'" class="pay-now-wrap">
              <a
                :href="`/checkout?order=${order.order_code}`"
                class="btn-pay-now"
              >
                Pay Now
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            </div>

            <!-- WA contact -->
            <a v-if="waLink" :href="waLink" target="_blank" class="btn-wa">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
              Contact Us on WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useUiStore } from '@/stores/ui'
import { storeToRefs } from 'pinia'
import axios from 'axios'

const route  = useRoute()
const { locale } = useI18n()
const uiStore = useUiStore()
const { siteSettings } = storeToRefs(uiStore)

const order   = ref(null)
const loading = ref(true)

const statusSteps = [
  { key: 'pending',   label: 'Booking Received' },
  { key: 'confirmed', label: 'Confirmed' },
  { key: 'processing', label: 'In Progress' },
  { key: 'completed', label: 'Completed' },
]

const statusOrder = ['pending', 'confirmed', 'processing', 'completed']

function isStepDone(key) {
  if (!order.value) return false
  if (order.value.status === 'cancelled') return false
  const cur = statusOrder.indexOf(order.value.status)
  const step = statusOrder.indexOf(key)
  return step < cur
}

function isStepActive(key) {
  return order.value?.status === key
}

function getStepDate(key) {
  if (!order.value) return null
  if (key === 'pending') return order.value.created_at
  if (key === 'confirmed') return order.value.confirmed_at
  return null
}

function getLocale(val) {
  if (!val) return ''
  if (typeof val === 'string') return val
  return val[locale.value] || val.en || Object.values(val)[0] || ''
}

function formatIDR(n) {
  if (!n && n !== 0) return '-'
  return 'IDR ' + new Intl.NumberFormat('id-ID').format(n)
}

function formatDate(d) {
  if (!d) return '-'
  return new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
}

const waLink = computed(() => {
  const n = siteSettings.value?.contact_whatsapp
  return n ? `https://wa.me/${n}` : null
})

const paymentStatusLabel = computed(() => {
  const m = {
    unpaid: '⏳ Awaiting Payment',
    dp_paid: '✅ DP Paid — Pending Full Payment',
    paid: '✅ Fully Paid',
    refunded: '↩ Refunded',
  }
  return m[order.value?.payment_status] || order.value?.payment_status
})

async function fetchOrder() {
  const pin = route.params.pin
  loading.value = true
  try {
    const { data } = await axios.get(`/public/track/${pin}`)
    order.value = data.data
  } catch {
    order.value = null
  } finally {
    loading.value = false
  }
}

onMounted(fetchOrder)
</script>

<style scoped>
.track-detail-page { padding: 2.5rem 0 5rem; min-height: 80vh; }
.container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }

/* Loading */
.sk-card { height: 500px; border-radius: 20px; background: linear-gradient(90deg, var(--theme-skeleton-base) 25%, var(--theme-skeleton-shine) 50%, var(--theme-skeleton-base) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
@keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }

/* Not Found */
.not-found { text-align: center; padding: 5rem 2rem; }
.nf-icon { font-size: 3rem; margin-bottom: 1rem; }
.not-found h2 { color: var(--theme-text); margin-bottom: 0.75rem; }
.not-found p { color: var(--theme-text-muted); margin-bottom: 1.5rem; line-height: 1.6; }
.btn-retry { display: inline-block; padding: 0.75rem 1.75rem; background: var(--color-gold); color: var(--color-navy-dark); border-radius: 10px; font-weight: 700; text-decoration: none; }

/* Header */
.detail-header {
  display: flex; align-items: center; gap: 1.5rem;
  margin-bottom: 2rem; flex-wrap: wrap;
}
.back-btn {
  display: inline-flex; align-items: center; gap: 0.4rem;
  font-size: 0.82rem; color: var(--theme-text-secondary); text-decoration: none;
  transition: color 0.2s;
}
.back-btn:hover { color: var(--color-gold); }
.header-info { flex: 1; }
.order-code { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--theme-text); letter-spacing: 0.05em; }
.order-date { font-size: 0.8rem; color: var(--theme-text-muted); }
.status-badge { padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; }
.badge-pending    { background: rgba(251,191,36,0.15); color: var(--color-pending); }
.badge-confirmed  { background: rgba(96,165,250,0.15); color: var(--color-confirmed); }
.badge-processing { background: rgba(167,139,250,0.15); color: var(--color-processing); }
.badge-completed  { background: rgba(52,211,153,0.15); color: var(--color-completed); }
.badge-cancelled  { background: rgba(248,113,113,0.15); color: var(--color-cancelled); }

/* Timeline */
.status-timeline {
  display: flex; align-items: flex-start;
  gap: 0; margin-bottom: 2.5rem;
  overflow-x: auto; padding-bottom: 0.5rem;
}
.timeline-step { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; flex: 1; position: relative; }
.tl-icon {
  width: 36px; height: 36px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.85rem; font-weight: 700;
  border: 2px solid var(--theme-border);
  color: var(--theme-text-muted); background: var(--theme-surface);
  transition: all 0.3s; flex-shrink: 0;
}
.timeline-step.active .tl-icon { border-color: var(--color-gold); color: var(--color-gold); background: var(--theme-surface-active); }
.timeline-step.done .tl-icon   { border-color: var(--color-success); background: var(--color-success); color: white; }
.tl-info { text-align: center; }
.tl-label { display: block; font-size: 0.72rem; font-weight: 600; color: var(--theme-text-secondary); }
.tl-date  { display: block; font-size: 0.68rem; color: var(--theme-text-muted); }
.tl-line {
  position: absolute; top: 18px; left: 50%;
  width: 100%; height: 2px;
  background: var(--theme-border);
  z-index: 0; transition: background 0.3s;
}
.tl-line.filled { background: var(--color-success); }

/* Grid */
.detail-grid { display: grid; grid-template-columns: 1fr 320px; gap: 2rem; align-items: start; }

/* Section Cards */
.section-card {
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border);
  border-radius: 16px; padding: 1.5rem;
  margin-bottom: 1.25rem;
}
.section-title { font-size: 0.9rem; font-weight: 700; color: var(--theme-text); margin-bottom: 1.25rem; }

/* Items */
.item-list { display: flex; flex-direction: column; gap: 1rem; }
.order-item {
  display: flex; justify-content: space-between; align-items: flex-start;
  padding: 0.875rem; background: var(--theme-surface-2); border-radius: 10px;
}
.item-name { display: block; font-weight: 600; font-size: 0.9rem; color: var(--theme-text); }
.item-tier { display: block; font-size: 0.75rem; color: var(--color-gold); margin-top: 0.2rem; }
.item-meta { display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.5rem; }
.item-meta span { display: flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; color: var(--theme-text-muted); }
.item-price { font-size: 0.9rem; font-weight: 700; color: var(--color-gold); flex-shrink: 0; }

/* Guest Info */
.info-grid { display: flex; flex-direction: column; gap: 0.5rem; }
.info-row { display: flex; gap: 1rem; font-size: 0.85rem; }
.info-label { min-width: 100px; color: var(--theme-text-muted); font-size: 0.8rem; }
.info-val { color: var(--theme-text); font-weight: 500; }

/* Payment List */
.payment-list { display: flex; flex-direction: column; gap: 0.75rem; }
.payment-row { display: flex; justify-content: space-between; align-items: center; }
.pay-info { display: flex; align-items: center; gap: 0.75rem; }
.pay-type  { font-size: 0.85rem; font-weight: 600; color: var(--theme-text); }
.pay-date  { font-size: 0.75rem; color: var(--theme-text-muted); }
.pay-amount { font-size: 0.9rem; font-weight: 700; color: var(--color-gold); }
.pay-status { font-size: 0.7rem; padding: 0.15rem 0.5rem; border-radius: 20px; font-weight: 700; }
.pstatus-success, .pstatus-paid { background: rgba(52,211,153,0.15); color: var(--color-success); }
.pstatus-pending { background: rgba(251,191,36,0.15); color: var(--color-warning); }
.pstatus-failed  { background: rgba(248,113,113,0.15); color: var(--color-error); }

/* Invoice Card */
.invoice-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 20px; padding: 1.5rem;
  box-shadow: var(--theme-card-shadow);
  position: sticky; top: 90px;
}
.invoice-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--theme-text); margin-bottom: 1rem; }

.invoice-pin {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.75rem 1rem;
  background: var(--theme-surface-active);
  border: 1px solid var(--theme-border-gold);
  border-radius: 10px; margin-bottom: 1.25rem;
}
.pin-label { font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--theme-text-secondary); }
.pin-val   { font-size: 1.2rem; font-weight: 800; letter-spacing: 0.15em; color: var(--color-gold); font-family: 'Playfair Display', serif; }

.invoice-rows { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1rem; }
.inv-row { display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--theme-text-secondary); }
.inv-row.total { font-weight: 700; font-size: 1rem; color: var(--theme-text); border-top: 1px solid var(--theme-border); padding-top: 0.5rem; margin-top: 0.25rem; }
.inv-row.paid  { font-size: 0.82rem; }
.inv-row.remaining { font-size: 0.82rem; }
.gold  { color: var(--color-gold) !important; }
.green { color: var(--color-success) !important; }
.amber { color: var(--color-warning) !important; }

.payment-status-chip {
  padding: 0.6rem 1rem; border-radius: 10px;
  font-size: 0.8rem; font-weight: 600;
  text-align: center; margin-bottom: 1.25rem;
}
.pchip-unpaid  { background: rgba(251,191,36,0.12); color: var(--color-warning); }
.pchip-dp_paid { background: rgba(96,165,250,0.12); color: var(--color-confirmed); }
.pchip-paid    { background: rgba(52,211,153,0.12); color: var(--color-success); }
.pchip-refunded { background: rgba(248,113,113,0.12); color: var(--color-cancelled); }

.pay-now-wrap { margin-bottom: 0.75rem; }
.btn-pay-now {
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.75rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.875rem;
  border-radius: 10px; text-decoration: none; transition: all 0.2s;
}
.btn-pay-now:hover { transform: translateY(-1px); }

.btn-wa {
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.625rem;
  background: #25d366; color: white;
  font-size: 0.82rem; font-weight: 600;
  border-radius: 10px; text-decoration: none; transition: background 0.2s;
}
.btn-wa:hover { background: #1da551; }

@media (max-width: 850px) {
  .detail-grid { grid-template-columns: 1fr; }
  .invoice-card { position: static; }
  .status-timeline { gap: 0; }
}
</style>
