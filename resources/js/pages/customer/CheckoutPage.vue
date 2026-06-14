<template>
  <div class="checkout-page">
    <div class="container">

      <!-- Step indicator -->
      <div class="steps">
        <div :class="['step', { active: step >= 1, done: step > 1 }]">
          <div class="step-icon">{{ step > 1 ? '✓' : '1' }}</div>
          <span>Guest Info</span>
        </div>
        <div class="step-line" :class="{ filled: step > 1 }"></div>
        <div :class="['step', { active: step >= 2, done: step > 2 }]">
          <div class="step-icon">{{ step > 2 ? '✓' : '2' }}</div>
          <span>Verify WA</span>
        </div>
        <div class="step-line" :class="{ filled: step > 2 }"></div>
        <div :class="['step', { active: step >= 3 }]">
          <div class="step-icon">3</div>
          <span>Payment</span>
        </div>
      </div>

      <div class="checkout-layout">

        <!-- LEFT: Form -->
        <div class="checkout-form-wrap">

          <!-- ═══ STEP 1: Guest Information ═══════════════════════ -->
          <div v-if="step === 1" class="form-card">
            <h2 class="form-title">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              Guest Information
            </h2>

            <div class="form-grid">
              <div class="form-group full">
                <label class="form-label required">Full Name</label>
                <input v-model="form.customer_name" type="text" class="form-input" placeholder="Your full name" />
                <span class="form-error" v-if="errors.customer_name">{{ errors.customer_name }}</span>
              </div>
              <div class="form-group">
                <label class="form-label required">WhatsApp Number</label>
                <div class="phone-input">
                  <span class="phone-prefix">🇮🇩 +62</span>
                  <input v-model="form.customer_phone" type="tel" class="form-input phone" placeholder="812 3456 7890" />
                </div>
                <span class="form-error" v-if="errors.customer_phone">{{ errors.customer_phone }}</span>
              </div>
              <div class="form-group">
                <label class="form-label">Email (optional)</label>
                <input v-model="form.customer_email" type="email" class="form-input" placeholder="your@email.com" />
              </div>
              <div class="form-group">
                <label class="form-label">Nationality</label>
                <input v-model="form.nationality" type="text" class="form-input" placeholder="e.g. Indonesian" />
              </div>
              <div class="form-group">
                <label class="form-label">Preferred Language</label>
                <select v-model="form.preferred_language" class="form-input">
                  <option value="en">English</option>
                  <option value="id">Indonesian</option>
                  <option value="zh">Chinese</option>
                  <option value="ja">Japanese</option>
                  <option value="ko">Korean</option>
                  <option value="ru">Russian</option>
                  <option value="de">German</option>
                  <option value="fr">French</option>
                </select>
              </div>
            </div>

            <div class="form-section">
              <h3 class="form-section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.1 19.79 19.79 0 0 1 1.61 4.5 2 2 0 0 1 3.6 2.32h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.06 6.06l.98-1.04a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.73 17"/></svg>
                Arrival Details
              </h3>
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Arrival Date</label>
                  <input v-model="form.arrival_date" type="date" class="form-input" :min="minDate" />
                </div>
                <div class="form-group">
                  <label class="form-label">Arrival Time</label>
                  <input v-model="form.arrival_time" type="time" class="form-input" />
                </div>
                <div class="form-group">
                  <label class="form-label">Flight Number</label>
                  <input v-model="form.flight_number" type="text" class="form-input" placeholder="e.g. GA 402" />
                </div>
                <div class="form-group">
                  <label class="form-label">Hotel / Villa Name</label>
                  <input v-model="form.hotel_name" type="text" class="form-input" placeholder="Your accommodation" />
                </div>
              </div>
            </div>

            <div class="form-section">
              <h3 class="form-section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Special Requests
              </h3>

              <div class="form-group full">
                <label class="form-label">Special Occasion</label>
                <input v-model="form.special_occasion" type="text" class="form-input" placeholder="e.g. Honeymoon, Birthday, Anniversary" />
              </div>

              <div class="form-group full">
                <label class="form-label">Special Request / Notes</label>
                <textarea v-model="form.special_request" class="form-input textarea" rows="3" placeholder="Any special requirements, dietary needs, accessibility needs, etc." />
              </div>

              <!-- Service addons -->
              <div class="form-group full">
                <label class="form-label">Additional Services <span class="hint">(charged separately)</span></label>
                <div class="addon-grid">
                  <label
                    v-for="addon in serviceAddons"
                    :key="addon.value"
                    :class="['addon-opt', { active: form.service_addons.includes(addon.value) }]"
                  >
                    <input
                      type="checkbox"
                      :value="addon.value"
                      v-model="form.service_addons"
                      hidden
                    />
                    <span class="addon-icon">{{ addon.icon }}</span>
                    <span class="addon-label">{{ addon.label }}</span>
                    <span class="addon-check" v-if="form.service_addons.includes(addon.value)">✓</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Payment type (carry over from cart page) -->
            <div class="pay-type-summary">
              <div class="pay-row">
                <span class="pay-label">Payment type</span>
                <span class="pay-val">{{ payType === 'dp' ? `Down Payment (${dpPct}%)` : 'Full Payment' }}</span>
              </div>
              <div class="pay-row">
                <span class="pay-label">Amount to pay</span>
                <span class="pay-total">{{ formatIDR(chargeAmount) }}</span>
              </div>
            </div>

            <button class="btn-next" @click="goToStep2" :disabled="submitting">
              Continue to Verification
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>

          <!-- ═══ STEP 2: WA OTP Verification ════════════════════ -->
          <div v-if="step === 2" class="form-card otp-card">
            <div class="otp-header">
              <div class="otp-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
              </div>
              <h2 class="otp-title">Verify WhatsApp</h2>
              <p class="otp-sub">We've sent a 6-digit OTP to<br><strong>{{ maskedPhone }}</strong></p>
            </div>

            <div class="otp-inputs">
              <input
                v-for="i in 6"
                :key="i"
                :ref="el => { if (el) otpRefs[i-1] = el }"
                type="text"
                maxlength="1"
                inputmode="numeric"
                class="otp-input"
                :class="{ filled: otpDigits[i-1], error: otpError }"
                v-model="otpDigits[i-1]"
                @input="onOtpInput(i-1)"
                @keydown="onOtpKeydown($event, i-1)"
                @paste="onOtpPaste"
              />
            </div>

            <p v-if="otpError" class="otp-error">{{ otpError }}</p>

            <button class="btn-verify" @click="verifyOtp" :disabled="otpCode.length < 6 || verifying">
              <span v-if="verifying" class="btn-spinner"></span>
              {{ verifying ? 'Verifying...' : 'Verify & Continue' }}
            </button>

            <div class="otp-resend">
              <button v-if="canResend" class="btn-resend" @click="resendOtp">Resend OTP</button>
              <span v-else class="resend-countdown">Resend in {{ resendCountdown }}s</span>
            </div>

            <button class="btn-back-step" @click="step = 1">← Change number</button>
          </div>

          <!-- ═══ STEP 3: Payment ═════════════════════════════════ -->
          <div v-if="step === 3" class="form-card payment-card">
            <div class="payment-success-head">
              <div class="success-check">✓</div>
              <h2>Booking Created!</h2>
              <p>Order <strong>{{ orderCode }}</strong> is ready for payment</p>
            </div>

            <div class="payment-info">
              <div class="info-row">
                <span>Order Code</span>
                <span class="info-val">{{ orderCode }}</span>
              </div>
              <div class="info-row">
                <span>Tracking PIN</span>
                <span class="info-val pin">{{ trackingPin }}</span>
              </div>
              <div class="info-row">
                <span>Amount</span>
                <span class="info-val gold">{{ formatIDR(chargeAmount) }}</span>
              </div>
              <div class="info-row">
                <span>Type</span>
                <span class="info-val">{{ payType === 'dp' ? `Down Payment (${dpPct}%)` : 'Full Payment' }}</span>
              </div>
            </div>

            <p class="pin-reminder">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              Save your PIN <strong>{{ trackingPin }}</strong> to track your order later
            </p>

            <button class="btn-pay" @click="openMidtrans" :disabled="!snapToken">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
              {{ snapToken ? 'Pay Now' : 'Preparing payment...' }}
            </button>

            <RouterLink :to="`/track/${trackingPin}`" class="btn-track">
              Track My Order →
            </RouterLink>
          </div>
        </div>

        <!-- RIGHT: Cart Summary -->
        <aside class="checkout-summary">
          <h3 class="summary-title">Order Summary</h3>
          <div class="sum-items">
            <div v-for="item in cart.items" :key="item.id" class="sum-item">
              <div class="sum-thumb">
                <img v-if="item.package?.thumbnail" :src="item.package.thumbnail" :alt="getLocale(item.package?.name)" />
                <span v-else>🌴</span>
              </div>
              <div class="sum-info">
                <span class="sum-name">{{ getLocale(item.package?.name) }}</span>
                <span class="sum-meta">{{ item.tier?.name }} · {{ item.pax_count }} pax · {{ formatDate(item.travel_date) }}</span>
              </div>
              <span class="sum-price">{{ formatIDR(item.subtotal) }}</span>
            </div>
          </div>
          <div class="sum-divider"></div>
          <div class="sum-row">
            <span>Subtotal</span>
            <span>{{ formatIDR(cart.total) }}</span>
          </div>
          <div class="sum-row charge" v-if="payType === 'dp'">
            <span>DP ({{ dpPct }}%)</span>
            <span class="gold">{{ formatIDR(chargeAmount) }}</span>
          </div>
          <div class="sum-row total">
            <span>To Pay</span>
            <span class="gold">{{ formatIDR(chargeAmount) }}</span>
          </div>
        </aside>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useI18n } from 'vue-i18n'
import axios from 'axios'

const router = useRouter()
const cart   = useCartStore()
const { locale } = useI18n()

const step       = ref(1)
const submitting = ref(false)
const verifying  = ref(false)
const otpError   = ref('')
const snapToken  = ref(null)
const orderCode  = ref('')
const trackingPin = ref('')
const dpPct      = ref(50)

// ─── Form ───────────────────────────────────────────────────────
const form = ref({
  customer_name:      '',
  customer_phone:     '',
  customer_email:     '',
  nationality:        '',
  preferred_language: 'en',
  arrival_date:       '',
  arrival_time:       '',
  flight_number:      '',
  hotel_name:         '',
  special_occasion:   '',
  special_request:    '',
  service_addons:     [],
})
const errors = ref({})

// ─── OTP ─────────────────────────────────────────────────────────
const otpDigits    = ref(['', '', '', '', '', ''])
const otpRefs      = ref([])
const canResend    = ref(false)
const resendCountdown = ref(60)
let resendTimer = null

const otpCode = computed(() => otpDigits.value.join(''))

// ─── Payment ─────────────────────────────────────────────────────
const payType = computed(() => sessionStorage.getItem('pay_type') || 'dp')
const chargeAmount = computed(() => {
  const total = cart.total
  return payType.value === 'dp' ? Math.round(total * dpPct.value / 100) : total
})

const serviceAddons = [
  { value: 'spa',       label: 'Spa Treatment',    icon: '💆' },
  { value: 'dining',    label: 'Fine Dining',       icon: '🍽' },
  { value: 'photo',     label: 'Photography',       icon: '📸' },
  { value: 'snorkel',   label: 'Snorkeling',        icon: '🤿' },
  { value: 'rafting',   label: 'White Water Rafting', icon: '🚣' },
  { value: 'atv',       label: 'ATV Ride',          icon: '🏍' },
]

const minDate = computed(() => {
  const d = new Date()
  d.setDate(d.getDate() + 1)
  return d.toISOString().split('T')[0]
})

const maskedPhone = computed(() => {
  const p = form.value.customer_phone.replace(/\D/g, '')
  if (p.length < 6) return '+62' + p
  return '+62' + p.slice(0, 2) + '****' + p.slice(-3)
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

function formatDate(d) {
  if (!d) return '-'
  return new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
}

function validateStep1() {
  errors.value = {}
  if (!form.value.customer_name.trim()) errors.value.customer_name = 'Name is required'
  if (!form.value.customer_phone.trim()) errors.value.customer_phone = 'WhatsApp number is required'
  else if (!/^[0-9+\s-]{8,15}$/.test(form.value.customer_phone)) {
    errors.value.customer_phone = 'Invalid phone number'
  }
  return Object.keys(errors.value).length === 0
}

async function goToStep2() {
  if (!validateStep1()) return
  submitting.value = true
  try {
    // Normalize phone (remove leading 0, add 62)
    let phone = form.value.customer_phone.replace(/\D/g, '')
    if (phone.startsWith('0')) phone = '62' + phone.slice(1)
    if (!phone.startsWith('62')) phone = '62' + phone
    form.value.customer_phone = phone

    // Send OTP
    await axios.post('/api/public/otp/send', { phone })
    step.value = 2
    startResendTimer()
    await nextTick()
    otpRefs.value[0]?.focus()
  } catch (e) {
    errors.value.customer_phone = e.response?.data?.message || 'Failed to send OTP'
  } finally {
    submitting.value = false
  }
}

function startResendTimer() {
  canResend.value = false
  resendCountdown.value = 60
  clearInterval(resendTimer)
  resendTimer = setInterval(() => {
    resendCountdown.value--
    if (resendCountdown.value <= 0) {
      clearInterval(resendTimer)
      canResend.value = true
    }
  }, 1000)
}

async function resendOtp() {
  try {
    await axios.post('/api/public/otp/resend', { phone: form.value.customer_phone })
    startResendTimer()
    otpDigits.value = ['', '', '', '', '', '']
    otpError.value = ''
    await nextTick()
    otpRefs.value[0]?.focus()
  } catch (e) {
    otpError.value = e.response?.data?.message || 'Failed to resend'
  }
}

function onOtpInput(idx) {
  const val = otpDigits.value[idx]
  // Only digits
  otpDigits.value[idx] = val.replace(/\D/g, '').slice(-1)
  otpError.value = ''
  // Move to next
  if (otpDigits.value[idx] && idx < 5) {
    nextTick(() => otpRefs.value[idx + 1]?.focus())
  }
}

function onOtpKeydown(e, idx) {
  if (e.key === 'Backspace' && !otpDigits.value[idx] && idx > 0) {
    otpRefs.value[idx - 1]?.focus()
  }
}

function onOtpPaste(e) {
  const text = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6)
  text.split('').forEach((c, i) => { otpDigits.value[i] = c })
  nextTick(() => otpRefs.value[Math.min(text.length, 5)]?.focus())
  e.preventDefault()
}

async function verifyOtp() {
  if (otpCode.value.length < 6) return
  verifying.value = true
  otpError.value  = ''
  try {
    await axios.post('/api/public/otp/verify', {
      phone: form.value.customer_phone,
      code:  otpCode.value,
    })
    // OTP verified — create booking
    await createBooking()
  } catch (e) {
    otpError.value = e.response?.data?.message || 'Invalid OTP code'
  } finally {
    verifying.value = false
  }
}

async function createBooking() {
  try {
    const { data } = await axios.post('/api/public/bookings', {
      ...form.value,
      payment_type: payType.value,
    }, {
      headers: { 'X-Cart-Session': cart.getSessionId() }
    })

    if (data.success) {
      orderCode.value   = data.order_code
      trackingPin.value = data.tracking_pin
      snapToken.value   = data.snap_token
      step.value = 3

      // Load Midtrans snap.js if not loaded
      if (data.snap_token) loadMidtransScript()
    }
  } catch (e) {
    otpError.value = e.response?.data?.message || 'Failed to create booking'
    step.value = 1
  }
}

function loadMidtransScript() {
  if (document.getElementById('midtrans-snap')) return
  const isProduction = false // TODO: from env
  const src = isProduction
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js'
  const clientKey = import.meta.env.VITE_MIDTRANS_CLIENT_KEY || ''

  const script = document.createElement('script')
  script.id    = 'midtrans-snap'
  script.src   = src
  script.setAttribute('data-client-key', clientKey)
  document.head.appendChild(script)
}

function openMidtrans() {
  if (!snapToken.value) return
  window.snap?.pay(snapToken.value, {
    onSuccess: () => { router.push(`/payment/success?order=${orderCode.value}&pin=${trackingPin.value}`) },
    onPending: () => { router.push(`/track/${trackingPin.value}`) },
    onError:   () => { /* stay on page */ },
    onClose:   () => { /* stay on page */ },
  })
}

onMounted(async () => {
  await cart.fetchCart()
  if (cart.isEmpty) { router.push('/cart'); return }

  try {
    const { data } = await axios.get('/api/public/settings')
    dpPct.value = parseInt(data.data?.dp_percentage ?? 50)
  } catch { /* use 50 */ }
})
</script>

<style scoped>
.checkout-page { min-height: 80vh; padding: 2.5rem 0 5rem; }
.container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }

/* Steps */
.steps {
  display: flex; align-items: center; justify-content: center;
  gap: 0; margin-bottom: 2.5rem; flex-wrap: wrap;
}
.step { display: flex; flex-direction: column; align-items: center; gap: 0.35rem; }
.step-icon {
  width: 36px; height: 36px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.85rem; font-weight: 700;
  border: 2px solid var(--theme-border);
  color: var(--theme-text-muted);
  background: var(--theme-surface);
  transition: all 0.3s;
}
.step.active .step-icon { border-color: var(--color-gold); color: var(--color-gold); background: var(--theme-surface-active); }
.step.done .step-icon   { border-color: var(--color-gold); background: var(--color-gold); color: var(--color-navy-dark); }
.step span { font-size: 0.72rem; color: var(--theme-text-muted); }
.step.active span, .step.done span { color: var(--color-gold); }
.step-line { flex: 1; max-width: 80px; height: 2px; background: var(--theme-border); margin: 0 0.5rem; margin-bottom: 1.2rem; transition: background 0.3s; }
.step-line.filled { background: var(--color-gold); }

/* Layout */
.checkout-layout { display: grid; grid-template-columns: 1fr 320px; gap: 2rem; align-items: start; }

/* Form Card */
.form-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: 20px; padding: 2rem;
}
.form-title {
  display: flex; align-items: center; gap: 0.6rem;
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem; color: var(--theme-text);
  margin-bottom: 1.75rem;
}

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-group.full { grid-column: 1 / -1; }

.form-label {
  font-size: 0.78rem; font-weight: 600; letter-spacing: 0.06em;
  text-transform: uppercase; color: var(--theme-text-secondary);
}
.form-label.required::after { content: ' *'; color: var(--color-gold); }
.hint { font-size: 0.7rem; font-weight: 400; color: var(--theme-text-muted); text-transform: none; letter-spacing: 0; }

.form-input {
  padding: 0.65rem 0.875rem;
  background: var(--theme-input-bg);
  border: 1.5px solid var(--theme-input-border);
  border-radius: 10px;
  color: var(--theme-input-text);
  font-size: 0.875rem; outline: none;
  transition: border-color 0.2s;
  width: 100%;
}
.form-input:focus { border-color: var(--color-gold); }
.form-input.textarea { resize: vertical; min-height: 90px; font-family: inherit; }
select.form-input { appearance: none; cursor: pointer; }
.form-error { font-size: 0.75rem; color: var(--color-error); }

.phone-input { display: flex; gap: 0; }
.phone-prefix {
  padding: 0.65rem 0.875rem;
  background: var(--theme-surface-2);
  border: 1.5px solid var(--theme-input-border);
  border-right: none;
  border-radius: 10px 0 0 10px;
  font-size: 0.875rem; color: var(--theme-text-secondary);
  white-space: nowrap;
}
.form-input.phone { border-radius: 0 10px 10px 0; border-left: none; }
.form-input.phone:focus { border-color: var(--color-gold); }

.form-section { margin-top: 1.75rem; padding-top: 1.5rem; border-top: 1px solid var(--theme-border); }
.form-section-title {
  display: flex; align-items: center; gap: 0.5rem;
  font-size: 0.85rem; font-weight: 600; color: var(--theme-text);
  margin-bottom: 1rem;
}

.addon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.5rem; }
.addon-opt {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.6rem 0.875rem;
  background: var(--theme-surface-2);
  border: 1.5px solid var(--theme-border);
  border-radius: 10px; cursor: pointer; transition: all 0.2s;
  position: relative;
}
.addon-opt:hover { border-color: var(--theme-border-gold); }
.addon-opt.active { border-color: var(--color-gold); background: var(--theme-surface-active); }
.addon-icon { font-size: 1rem; }
.addon-label { font-size: 0.78rem; color: var(--theme-text); flex: 1; }
.addon-check { font-size: 0.7rem; color: var(--color-gold); font-weight: 700; }

.pay-type-summary {
  background: var(--theme-surface-2);
  border: 1px solid var(--theme-border-gold);
  border-radius: 12px; padding: 1rem 1.25rem;
  margin-top: 1.5rem; margin-bottom: 1.5rem;
}
.pay-row { display: flex; justify-content: space-between; align-items: center; }
.pay-row + .pay-row { margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid var(--theme-border); }
.pay-label { font-size: 0.82rem; color: var(--theme-text-secondary); }
.pay-val   { font-size: 0.85rem; color: var(--theme-text); font-weight: 600; }
.pay-total { font-size: 1.1rem; color: var(--color-gold); font-weight: 700; }

.btn-next {
  width: 100%;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.875rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.95rem;
  border: none; border-radius: 12px; cursor: pointer; transition: all 0.3s;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
}
.btn-next:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(201,168,76,0.5); }
.btn-next:disabled { opacity: 0.5; cursor: not-allowed; }

/* OTP */
.otp-card { text-align: center; }
.otp-header { margin-bottom: 2rem; }
.otp-icon { width: 64px; height: 64px; background: #25d366; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; }
.otp-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--theme-text); margin-bottom: 0.5rem; }
.otp-sub { font-size: 0.875rem; color: var(--theme-text-secondary); line-height: 1.6; }

.otp-inputs { display: flex; gap: 0.625rem; justify-content: center; margin-bottom: 1.5rem; }
.otp-input {
  width: 48px; height: 56px;
  text-align: center; font-size: 1.4rem; font-weight: 700;
  background: var(--theme-input-bg);
  border: 2px solid var(--theme-input-border);
  border-radius: 12px; color: var(--theme-input-text); outline: none;
  transition: all 0.2s;
}
.otp-input.filled { border-color: var(--color-gold); background: var(--theme-surface-active); }
.otp-input.error  { border-color: var(--color-error); }
.otp-input:focus  { border-color: var(--color-gold); }
.otp-error { font-size: 0.82rem; color: var(--color-error); margin-bottom: 1rem; }

.btn-verify {
  width: 100%; max-width: 300px;
  padding: 0.875rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.95rem;
  border: none; border-radius: 12px; cursor: pointer; transition: all 0.3s;
  display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
  margin-bottom: 1.25rem;
}
.btn-verify:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-spinner {
  width: 16px; height: 16px;
  border: 2px solid rgba(27,58,110,0.3); border-top-color: var(--color-navy-dark);
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.otp-resend { margin-bottom: 1rem; font-size: 0.82rem; }
.btn-resend { background: none; border: none; color: var(--color-gold); cursor: pointer; font-weight: 600; }
.btn-resend:hover { text-decoration: underline; }
.resend-countdown { color: var(--theme-text-muted); }
.btn-back-step { background: none; border: none; color: var(--theme-text-muted); cursor: pointer; font-size: 0.82rem; }
.btn-back-step:hover { color: var(--theme-text); }

/* Payment step */
.payment-card { text-align: center; }
.payment-success-head { margin-bottom: 2rem; }
.success-check {
  width: 64px; height: 64px; border-radius: 50%;
  background: rgba(52,211,153,0.15); border: 2px solid var(--color-success);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.5rem; color: var(--color-success);
  margin: 0 auto 1rem;
}
.payment-success-head h2 { font-family: 'Playfair Display', serif; color: var(--theme-text); }
.payment-success-head p  { color: var(--theme-text-secondary); font-size: 0.875rem; }

.payment-info {
  background: var(--theme-surface-2);
  border-radius: 12px; padding: 1rem 1.25rem;
  margin-bottom: 1.25rem; text-align: left;
}
.info-row {
  display: flex; justify-content: space-between;
  font-size: 0.85rem; padding: 0.4rem 0;
  color: var(--theme-text-secondary);
  border-bottom: 1px solid var(--theme-border);
}
.info-row:last-child { border-bottom: none; }
.info-val { font-weight: 600; color: var(--theme-text); }
.info-val.pin { letter-spacing: 0.15em; font-size: 1rem; color: var(--color-gold); }
.info-val.gold { color: var(--color-gold); }

.pin-reminder {
  display: flex; align-items: center; gap: 0.5rem;
  background: rgba(201,168,76,0.08); border: 1px solid var(--theme-border-gold);
  border-radius: 10px; padding: 0.75rem 1rem;
  font-size: 0.8rem; color: var(--theme-text-secondary);
  margin-bottom: 1.5rem; text-align: left;
}

.btn-pay {
  width: 100%;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.875rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.95rem;
  border: none; border-radius: 12px; cursor: pointer; transition: all 0.3s;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
  margin-bottom: 0.75rem;
}
.btn-pay:hover:not(:disabled) { transform: translateY(-2px); }
.btn-pay:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-track {
  display: block; width: 100%; padding: 0.75rem;
  background: var(--theme-surface-2); border: 1px solid var(--theme-border);
  border-radius: 12px; color: var(--theme-text-secondary); text-decoration: none;
  font-size: 0.875rem; font-weight: 600; transition: all 0.2s;
  text-align: center;
}
.btn-track:hover { border-color: var(--theme-border-gold); color: var(--color-gold); }

/* Summary */
.checkout-summary {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 20px; padding: 1.5rem;
  position: sticky; top: 90px;
  box-shadow: var(--theme-card-shadow);
}
.summary-title { font-family: 'Playfair Display', serif; font-size: 1rem; color: var(--theme-text); margin-bottom: 1rem; }
.sum-items { display: flex; flex-direction: column; gap: 0.75rem; }
.sum-item { display: flex; align-items: center; gap: 0.75rem; }
.sum-thumb {
  width: 44px; height: 44px; border-radius: 8px; overflow: hidden;
  background: var(--theme-surface-2); flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.sum-thumb img { width: 100%; height: 100%; object-fit: cover; }
.sum-info { flex: 1; }
.sum-name { display: block; font-size: 0.8rem; font-weight: 600; color: var(--theme-text); }
.sum-meta { display: block; font-size: 0.7rem; color: var(--theme-text-muted); }
.sum-price { font-size: 0.82rem; font-weight: 600; color: var(--color-gold); flex-shrink: 0; }

.sum-divider { height: 1px; background: var(--theme-border); margin: 1rem 0; }
.sum-row { display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--theme-text-secondary); margin-bottom: 0.4rem; }
.sum-row.total { font-weight: 700; font-size: 1rem; color: var(--theme-text); margin-top: 0.5rem; border-top: 1px solid var(--theme-border); padding-top: 0.75rem; }
.gold { color: var(--color-gold) !important; }

@media (max-width: 800px) {
  .checkout-layout { grid-template-columns: 1fr; }
  .checkout-summary { position: static; order: -1; }
  .form-grid { grid-template-columns: 1fr; }
  .form-group.full { grid-column: 1; }
}
</style>
