<template>
  <div class="track-page">
    <div class="container">

      <div class="track-hero">
        <span class="hero-label">Order Tracking</span>
        <h1 class="hero-title">Track Your Booking</h1>
        <p class="hero-sub">Enter your 4-digit PIN received via WhatsApp to check your booking status</p>
      </div>

      <div class="track-card">
        <div class="track-icon">🔍</div>
        <h2 class="track-card-title">Enter Your Tracking PIN</h2>

        <div class="pin-inputs">
          <input
            v-for="i in 4"
            :key="i"
            :ref="el => { if (el) pinRefs[i-1] = el }"
            type="text"
            maxlength="1"
            inputmode="text"
            class="pin-input"
            :class="{ filled: pinDigits[i-1], error: trackError }"
            v-model="pinDigits[i-1]"
            @input="onPinInput(i-1)"
            @keydown="onPinKeydown($event, i-1)"
            @paste="onPinPaste"
          />
        </div>

        <p v-if="trackError" class="track-error">{{ trackError }}</p>

        <button class="btn-track" @click="doTrack" :disabled="pinCode.length < 4 || tracking">
          <span v-if="tracking" class="btn-spinner"></span>
          <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          {{ tracking ? 'Searching...' : 'Track Order' }}
        </button>

        <div class="track-help">
          <p>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Your 4-digit PIN was sent to your WhatsApp after booking confirmation
          </p>
          <p>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Need help? 
            <a v-if="waLink" :href="waLink" target="_blank" class="help-wa-link">Chat with us on WhatsApp</a>
          </p>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useUiStore } from '@/stores/ui'
import { storeToRefs } from 'pinia'

const router   = useRouter()
const route    = useRoute()
const uiStore  = useUiStore()
const { siteSettings } = storeToRefs(uiStore)

const pinDigits  = ref(['', '', '', ''])
const pinRefs    = ref([])
const tracking   = ref(false)
const trackError = ref('')

const pinCode = computed(() => pinDigits.value.join(''))
const waLink  = computed(() => {
  const n = siteSettings.value?.contact_whatsapp
  return n ? `https://wa.me/${n}` : null
})

function onPinInput(idx) {
  const val = pinDigits.value[idx]
  pinDigits.value[idx] = val.replace(/\s/g, '').slice(-1).toUpperCase()
  trackError.value = ''
  if (pinDigits.value[idx] && idx < 3) {
    nextTick(() => pinRefs.value[idx + 1]?.focus())
  }
}

function onPinKeydown(e, idx) {
  if (e.key === 'Backspace' && !pinDigits.value[idx] && idx > 0) {
    pinRefs.value[idx - 1]?.focus()
  }
}

function onPinPaste(e) {
  const text = e.clipboardData.getData('text').replace(/\s/g, '').toUpperCase().slice(0, 4)
  text.split('').forEach((c, i) => { pinDigits.value[i] = c })
  nextTick(() => pinRefs.value[Math.min(text.length, 3)]?.focus())
  e.preventDefault()
}

async function doTrack() {
  const pin = pinCode.value.trim()
  if (pin.length < 4) return
  tracking.value  = true
  trackError.value = ''
  try {
    router.push(`/track/${pin}`)
  } finally {
    tracking.value = false
  }
}

onMounted(async () => {
  // Auto-fill from URL query or route param
  const pinFromUrl = route.query.pin || route.params.pin
  if (pinFromUrl) {
    const p = String(pinFromUrl).toUpperCase().slice(0, 4)
    p.split('').forEach((c, i) => { pinDigits.value[i] = c })
  }
  await nextTick()
  pinRefs.value[0]?.focus()
})
</script>

<style scoped>
.track-page { min-height: 80vh; display: flex; align-items: center; padding: 4rem 0; }
.container { max-width: 520px; margin: 0 auto; padding: 0 1.5rem; width: 100%; }

.track-hero { text-align: center; margin-bottom: 2.5rem; }
.hero-label { display: inline-block; font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-gold); margin-bottom: 0.75rem; }
.hero-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.75rem, 4vw, 2.5rem);
  color: var(--theme-text); margin-bottom: 0.75rem;
}
.hero-sub { font-size: 0.9rem; color: var(--theme-text-secondary); line-height: 1.6; }

.track-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border-gold);
  border-radius: 24px; padding: 2.5rem 2rem;
  box-shadow: var(--theme-card-shadow);
  text-align: center;
}
.track-icon { font-size: 2.5rem; margin-bottom: 1rem; }
.track-card-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem; color: var(--theme-text); margin-bottom: 2rem;
}

.pin-inputs {
  display: flex; gap: 0.875rem; justify-content: center; margin-bottom: 1.5rem;
}
.pin-input {
  width: 64px; height: 72px;
  text-align: center; font-size: 1.6rem; font-weight: 700; letter-spacing: 0.1em;
  background: var(--theme-input-bg);
  border: 2px solid var(--theme-input-border);
  border-radius: 14px; color: var(--theme-input-text); outline: none;
  text-transform: uppercase;
  transition: all 0.2s;
  font-family: 'Playfair Display', serif;
}
.pin-input.filled { border-color: var(--color-gold); background: var(--theme-surface-active); }
.pin-input.error  { border-color: var(--color-error); }
.pin-input:focus  { border-color: var(--color-gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.15); }

.track-error { font-size: 0.82rem; color: var(--color-error); margin-bottom: 1rem; }

.btn-track {
  display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
  padding: 0.875rem 2.5rem;
  background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
  color: var(--color-navy-dark); font-weight: 700; font-size: 0.95rem;
  border: none; border-radius: 12px; cursor: pointer;
  transition: all 0.3s; box-shadow: 0 4px 20px rgba(201,168,76,0.35);
  width: 100%; margin-bottom: 1.75rem;
}
.btn-track:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(201,168,76,0.5); }
.btn-track:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
.btn-spinner {
  width: 16px; height: 16px;
  border: 2px solid rgba(27,58,110,0.3); border-top-color: var(--color-navy-dark);
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.track-help {
  display: flex; flex-direction: column; gap: 0.6rem;
  border-top: 1px solid var(--theme-border); padding-top: 1.25rem;
  text-align: left;
}
.track-help p {
  display: flex; align-items: flex-start; gap: 0.5rem;
  font-size: 0.8rem; color: var(--theme-text-muted); line-height: 1.5;
}
.track-help svg { flex-shrink: 0; margin-top: 2px; }
.help-wa-link { color: var(--color-gold); text-decoration: none; font-weight: 600; }
.help-wa-link:hover { text-decoration: underline; }
</style>
