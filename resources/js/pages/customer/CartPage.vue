<template>
  <div class="cart-page">
    <div class="container">

      <!-- Header -->
      <div class="page-head">
        <RouterLink to="/packages" class="back-btn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Back to Packages
        </RouterLink>
        <h1 class="page-title">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          Your Cart
          <span class="cart-count" v-if="!cart.isEmpty">{{ cart.totalItems }}</span>
        </h1>
      </div>

      <!-- Empty State -->
      <div v-if="cart.isEmpty && !cart.loading" class="empty-cart">
        <div class="empty-icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Start by exploring our exclusive tour packages</p>
        <RouterLink to="/packages" class="btn-primary">Browse Packages</RouterLink>
      </div>

      <!-- Cart Content -->
      <div v-else class="cart-layout">

        <!-- Cart Items -->
        <div class="cart-items">
          <div v-if="cart.loading" class="loading-bar"></div>

          <div
            v-for="item in cart.items"
            :key="item.id"
            class="cart-item"
          >
            <div class="item-thumb">
              <img
                v-if="item.package?.thumbnail"
                :src="item.package.thumbnail"
                :alt="getLocale(item.package?.name)"
                class="thumb-img"
              />
              <div v-else class="thumb-placeholder">🌴</div>
            </div>

            <div class="item-info">
              <RouterLink
                :to="`/packages/${item.package?.slug}`"
                class="item-name"
              >
                {{ getLocale(item.package?.name) }}
              </RouterLink>
              <div class="item-meta">
                <span class="meta-tag">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  {{ formatDate(item.travel_date) }}
                </span>
                <span class="meta-tag tier">{{ item.tier?.name }}</span>
                <span class="meta-tag">{{ item.package?.duration_label }}</span>
              </div>
              <div class="item-price-row">
                <div class="item-pax">
                  <button class="pax-btn" @click="adjustPax(item, -1)" :disabled="item.pax_count <= (item.tier?.min_pax ?? 1)">−</button>
                  <span>{{ item.pax_count }} pax</span>
                  <button class="pax-btn" @click="adjustPax(item, 1)" :disabled="item.tier?.max_pax && item.pax_count >= item.tier?.max_pax">+</button>
                </div>
                <div class="item-subtotal">
                  <span class="subtotal-label">{{ formatIDR(item.unit_price) }} × {{ item.pax_count }}</span>
                  <span class="subtotal-val">{{ formatIDR(item.subtotal) }}</span>
                </div>
              </div>
            </div>

            <button class="item-remove" @click="removeItem(item.id)" title="Remove">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            </button>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
          <h3 class="summary-title">Order Summary</h3>

          <!-- Items list in summary -->
          <div class="summary-items">
            <div v-for="item in cart.items" :key="item.id" class="sum-item">
              <span class="sum-name">{{ getLocale(item.package?.name) }} ({{ item.pax_count }}px)</span>
              <span>{{ formatIDR(item.subtotal) }}</span>
            </div>
          </div>

          <div class="sum-divider"></div>

          <div class="sum-total-row">
            <span>Total</span>
            <span class="sum-total">{{ formatIDR(cart.total) }}</span>
          </div>

          <!-- Payment type selector -->
          <div class="payment-type">
            <h4 class="payment-type-title">Payment Option</h4>
            <div class="payment-opts">
              <label :class="['pay-opt', { active: payType === 'dp' }]">
                <input type="radio" v-model="payType" value="dp" hidden />
                <div class="pay-opt-icon">💳</div>
                <div>
                  <span class="pay-opt-name">Down Payment (DP)</span>
                  <span class="pay-opt-desc">Pay {{ dpPct }}% now · {{ formatIDR(dpAmount) }}</span>
                </div>
              </label>
              <label :class="['pay-opt', { active: payType === 'full' }]">
                <input type="radio" v-model="payType" value="full" hidden />
                <div class="pay-opt-icon">✅</div>
                <div>
                  <span class="pay-opt-name">Full Payment</span>
                  <span class="pay-opt-desc">Pay total · {{ formatIDR(cart.total) }}</span>
                </div>
              </label>
            </div>
          </div>

          <div class="charge-amount">
            <span class="charge-label">{{ payType === 'dp' ? `Amount to pay (${dpPct}% DP)` : 'Amount to pay (Full)' }}</span>
            <span class="charge-val">{{ formatIDR(chargeAmount) }}</span>
          </div>

          <RouterLink to="/checkout" class="btn-checkout">
            Proceed to Checkout
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </RouterLink>

          <p class="ssl-note">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Secured by Midtrans · SSL Encrypted
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useI18n } from 'vue-i18n'
import axios from 'axios'

const cart = useCartStore()
const { locale } = useI18n()

const payType = ref('dp')
const dpPct   = ref(50)

function getLocale(val) {
  if (!val) return ''
  if (typeof val === 'string') return val
  return val[locale.value] || val.en || Object.values(val)[0] || ''
}

function formatIDR(n) {
  if (!n) return '-'
  return 'IDR ' + new Intl.NumberFormat('id-ID').format(n)
}

function formatDate(d) {
  if (!d) return '-'
  return new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
}

const dpAmount    = computed(() => Math.round(cart.total * dpPct.value / 100))
const chargeAmount = computed(() => payType.value === 'dp' ? dpAmount.value : cart.total)

async function adjustPax(item, delta) {
  const next = item.pax_count + delta
  if (next < (item.tier?.min_pax ?? 1)) return
  if (item.tier?.max_pax && next > item.tier.max_pax) return
  await cart.updateItem(item.id, next)
}

async function removeItem(id) {
  await cart.removeItem(id)
}

// Persist payType choice for checkout page
function watchPayType() {
  sessionStorage.setItem('pay_type', payType.value)
}

// Load DP percentage from settings
async function loadSettings() {
  try {
    const { data } = await axios.get('/api/public/settings')
    dpPct.value = parseInt(data.data?.dp_percentage ?? 50)
  } catch { /* use default 50% */ }
}

onMounted(async () => {
  await cart.fetchCart()
  await loadSettings()
  // Restore pay type if coming back
  const saved = sessionStorage.getItem('pay_type')
  if (saved) payType.value = saved
})

import { watch } from 'vue'
watch(payType, watchPayType)
</script>

<style scoped>
.cart-page { min-height: 80vh; padding: 2rem 0 5rem; }
.container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }

/* Head */
.page-head { margin-bottom: 2rem; }
.back-btn {
  display: inline-flex; align-items: center; gap: 0.4rem;
  font-size: 0.85rem; color: var(--theme-text-secondary); text-decoration: none;
  margin-bottom: 1rem; transition: color 0.2s;
}
.back-btn:hover { color: var(--color-gold); }
.page-title {
  display: flex; align-items: center; gap: 0.75rem;
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.5rem, 3vw, 2rem);
  color: var(--theme-text);
}
.cart-count {
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem; font-weight: 700;
  background: var(--color-gold); color: var(--color-navy-dark);
  border-radius: 50%; width: 26px; height: 26px;
  display: flex; align-items: center; justify-content: center;
}

/* Empty */
.empty-cart { text-align: center; padding: 6rem 2rem; }
.empty-icon { font-size: 4rem; margin-bottom: 1rem; }
.empty-cart h2 { color: var(--theme-text); margin-bottom: 0.5rem; }
.empty-cart p  { color: var(--theme-text-muted); margin-bottom: 2rem; }
.btn-primary {
  display: inline-flex; align-items: center;
  padding: 0.875rem 2rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; border-radius: 50px;
  text-decoration: none; transition: all 0.3s;
  box-shadow: 0 4px 16px rgba(201,168,76,0.3);
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.45); }

/* Layout */
.cart-layout { display: grid; grid-template-columns: 1fr 360px; gap: 2rem; align-items: start; }

/* Loading bar */
.loading-bar { height: 3px; border-radius: 2px; background: linear-gradient(90deg, var(--color-gold), var(--color-gold-dark)); animation: shimmer 1.2s infinite; }

/* Cart Items */
.cart-items { display: flex; flex-direction: column; gap: 1rem; }
.cart-item {
  display: flex; gap: 1.25rem; align-items: flex-start;
  padding: 1.25rem;
  background: var(--theme-card-bg);
  border: 1px solid var(--theme-border);
  border-radius: 16px;
  transition: border-color 0.2s;
}
.cart-item:hover { border-color: var(--theme-border-gold); }

.item-thumb { flex-shrink: 0; width: 80px; height: 80px; border-radius: 10px; overflow: hidden; }
.thumb-img { width: 100%; height: 100%; object-fit: cover; }
.thumb-placeholder { width: 100%; height: 100%; background: var(--theme-surface-2); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }

.item-info { flex: 1; }
.item-name {
  display: block; font-weight: 600; font-size: 0.95rem;
  color: var(--theme-text); text-decoration: none; margin-bottom: 0.5rem;
}
.item-name:hover { color: var(--color-gold); }

.item-meta { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.75rem; }
.meta-tag {
  display: inline-flex; align-items: center; gap: 0.3rem;
  font-size: 0.72rem; padding: 0.2rem 0.6rem;
  background: var(--theme-surface); border: 1px solid var(--theme-border);
  border-radius: 20px; color: var(--theme-text-secondary);
}
.meta-tag.tier { border-color: var(--theme-border-gold); color: var(--color-gold); }

.item-price-row { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
.item-pax {
  display: flex; align-items: center; gap: 0.6rem;
  font-size: 0.875rem; color: var(--theme-text-secondary);
}
.pax-btn {
  width: 26px; height: 26px;
  background: var(--theme-surface); border: 1px solid var(--theme-border);
  border-radius: 50%; cursor: pointer; color: var(--theme-text);
  font-size: 0.9rem; transition: all 0.15s;
  display: flex; align-items: center; justify-content: center;
}
.pax-btn:hover:not(:disabled) { background: var(--color-gold); color: var(--color-navy-dark); border-color: var(--color-gold); }
.pax-btn:disabled { opacity: 0.3; cursor: not-allowed; }

.item-subtotal { text-align: right; }
.subtotal-label { display: block; font-size: 0.72rem; color: var(--theme-text-muted); }
.subtotal-val   { font-size: 1rem; font-weight: 700; color: var(--color-gold); }

.item-remove {
  background: none; border: none; cursor: pointer;
  color: var(--theme-text-muted); padding: 0.25rem;
  transition: color 0.2s; flex-shrink: 0;
}
.item-remove:hover { color: #f87171; }

/* Order Summary */
.order-summary {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 20px; padding: 1.5rem;
  box-shadow: var(--theme-card-shadow);
  position: sticky; top: 90px;
}
.summary-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.15rem; color: var(--theme-text);
  margin-bottom: 1.25rem;
}
.summary-items { display: flex; flex-direction: column; gap: 0.5rem; }
.sum-item { display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--theme-text-secondary); }
.sum-name { flex: 1; margin-right: 1rem; }

.sum-divider { height: 1px; background: var(--theme-border); margin: 1rem 0; }
.sum-total-row { display: flex; justify-content: space-between; font-size: 1rem; color: var(--theme-text); font-weight: 600; margin-bottom: 1.5rem; }
.sum-total { font-size: 1.2rem; color: var(--color-gold); }

/* Payment type */
.payment-type { margin-bottom: 1.25rem; }
.payment-type-title { font-size: 0.78rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--theme-text-secondary); margin-bottom: 0.75rem; }
.payment-opts { display: flex; flex-direction: column; gap: 0.5rem; }
.pay-opt {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.875rem 1rem;
  background: var(--theme-surface-2);
  border: 1.5px solid var(--theme-border);
  border-radius: 12px; cursor: pointer; transition: all 0.2s;
}
.pay-opt:hover { border-color: var(--theme-border-gold); }
.pay-opt.active { border-color: var(--color-gold); background: var(--theme-surface-active); }
.pay-opt-icon { font-size: 1.2rem; flex-shrink: 0; }
.pay-opt-name { display: block; font-weight: 600; font-size: 0.85rem; color: var(--theme-text); }
.pay-opt-desc { display: block; font-size: 0.75rem; color: var(--theme-text-muted); }

.charge-amount {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.75rem 1rem;
  background: var(--theme-surface-2); border-radius: 10px;
  margin-bottom: 1.25rem;
}
.charge-label { font-size: 0.8rem; color: var(--theme-text-secondary); }
.charge-val { font-size: 1.1rem; font-weight: 700; color: var(--color-gold); }

.btn-checkout {
  width: 100%;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.875rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.95rem;
  border-radius: 12px; text-decoration: none;
  transition: all 0.3s;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
  margin-bottom: 0.75rem;
}
.btn-checkout:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(201,168,76,0.5); }

.ssl-note {
  display: flex; align-items: center; justify-content: center; gap: 0.4rem;
  font-size: 0.72rem; color: var(--theme-text-muted); text-align: center;
}

@keyframes shimmer { from { background-position: 200% 0; } to { background-position: -200% 0; } }

@media (max-width: 800px) {
  .cart-layout { grid-template-columns: 1fr; }
  .order-summary { position: static; }
}
@media (max-width: 500px) {
  .cart-item { flex-wrap: wrap; }
  .item-thumb { width: 60px; height: 60px; }
}
</style>
