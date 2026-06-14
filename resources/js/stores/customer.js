// stores/customer.js — WA OTP Authentication Store
// Customer login via WhatsApp OTP (no email/password)

import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useCustomerStore = defineStore('customer', () => {
  // ─── State ────────────────────────────────────────────────────────
  const token    = ref(localStorage.getItem('customer_token') || null)
  const customer = ref(JSON.parse(localStorage.getItem('customer_data') || 'null'))
  const loading  = ref(false)

  // OTP flow state
  const otpPhone     = ref('')
  const otpPurpose   = ref('login') // 'login' | 'checkout'
  const otpSent      = ref(false)
  const otpVerified  = ref(false) // for checkout flow
  const otpExpiresIn = ref(0)     // seconds remaining

  // ─── Computed ──────────────────────────────────────────────────────
  const isLoggedIn  = computed(() => !!token.value && !!customer.value)
  const customerName = computed(() => customer.value?.name || 'Guest')
  const customerPhone = computed(() => customer.value?.phone || otpPhone.value)

  // ─── Axios Header Helper ───────────────────────────────────────────
  function authHeaders() {
    return token.value ? { Authorization: `Bearer ${token.value}` } : {}
  }

  // ─── OTP: Send ────────────────────────────────────────────────────
  async function sendOtp(phone, purpose = 'login') {
    loading.value = true
    try {
      const res = await axios.post('/public/otp/send', { phone, purpose })
      otpPhone.value     = phone
      otpPurpose.value   = purpose
      otpSent.value      = true
      otpExpiresIn.value = res.data.expires_in || 600

      // In development, log debug OTP
      if (res.data.debug_otp) {
        console.info(`[DEV] OTP for ${phone}: ${res.data.debug_otp}`)
      }

      return { success: true, message: res.data.message }
    } catch (err) {
      return {
        success: false,
        message: err.response?.data?.message || 'Failed to send OTP',
        errors: err.response?.data?.errors,
      }
    } finally {
      loading.value = false
    }
  }

  // ─── OTP: Verify ──────────────────────────────────────────────────
  async function verifyOtp(otpCode) {
    loading.value = true
    try {
      const res = await axios.post('/public/otp/verify', {
        phone:    otpPhone.value,
        otp_code: otpCode,
        purpose:  otpPurpose.value,
      })

      if (otpPurpose.value === 'login') {
        // Store Sanctum token + customer data
        token.value    = res.data.token
        customer.value = res.data.customer

        localStorage.setItem('customer_token', res.data.token)
        localStorage.setItem('customer_data', JSON.stringify(res.data.customer))
        localStorage.setItem('customer_token_expires', res.data.expires_at)

        // Set axios default header for subsequent requests
        axios.defaults.headers.common['X-Customer-Token'] = res.data.token
      } else {
        // Checkout purpose — just mark as verified
        otpVerified.value = true
      }

      otpSent.value = false
      return { success: true, purpose: otpPurpose.value, data: res.data }
    } catch (err) {
      return {
        success: false,
        message: err.response?.data?.message || 'Invalid OTP code',
      }
    } finally {
      loading.value = false
    }
  }

  // ─── Fetch Customer Bookings ───────────────────────────────────────
  async function fetchBookings(page = 1) {
    if (!isLoggedIn.value) return { success: false, message: 'Not logged in' }
    loading.value = true
    try {
      const res = await axios.get('/customer/bookings', {
        params: { page },
        headers: authHeaders(),
      })
      return { success: true, data: res.data }
    } catch (err) {
      if (err.response?.status === 401) logout()
      return { success: false, message: err.response?.data?.message }
    } finally {
      loading.value = false
    }
  }

  // ─── Fetch Single Booking ──────────────────────────────────────────
  async function fetchBookingDetail(orderCode) {
    if (!isLoggedIn.value) return { success: false, message: 'Not logged in' }
    loading.value = true
    try {
      const res = await axios.get(`/customer/bookings/${orderCode}`, {
        headers: authHeaders(),
      })
      return { success: true, booking: res.data.booking }
    } catch (err) {
      return { success: false, message: err.response?.data?.message }
    } finally {
      loading.value = false
    }
  }

  // ─── Refresh customer profile ─────────────────────────────────────
  async function refreshMe() {
    if (!token.value) return
    try {
      const res = await axios.get('/customer/me', { headers: authHeaders() })
      customer.value = res.data.customer
      localStorage.setItem('customer_data', JSON.stringify(res.data.customer))
    } catch (err) {
      if (err.response?.status === 401) logout()
    }
  }

  // ─── Logout ───────────────────────────────────────────────────────
  async function logout() {
    if (token.value) {
      try {
        await axios.post('/customer/logout', {}, { headers: authHeaders() })
      } catch (_) { /* silent */ }
    }
    token.value    = null
    customer.value = null
    otpPhone.value  = ''
    otpSent.value   = false
    otpVerified.value = false

    localStorage.removeItem('customer_token')
    localStorage.removeItem('customer_data')
    localStorage.removeItem('customer_token_expires')
    delete axios.defaults.headers.common['X-Customer-Token']
  }

  // ─── Reset OTP state ──────────────────────────────────────────────
  function resetOtp() {
    otpPhone.value    = ''
    otpSent.value     = false
    otpVerified.value = false
    otpExpiresIn.value = 0
  }

  // ─── Init: restore token into axios on app boot ───────────────────
  function init() {
    const storedToken   = localStorage.getItem('customer_token')
    const storedExpires = localStorage.getItem('customer_token_expires')

    if (storedToken && storedExpires) {
      const isExpired = new Date(storedExpires) < new Date()
      if (isExpired) {
        logout()
        return
      }
      token.value    = storedToken
      customer.value = JSON.parse(localStorage.getItem('customer_data') || 'null')
      axios.defaults.headers.common['X-Customer-Token'] = storedToken
    }
  }

  return {
    // state
    token, customer, loading,
    otpPhone, otpPurpose, otpSent, otpVerified, otpExpiresIn,
    // computed
    isLoggedIn, customerName, customerPhone,
    // actions
    sendOtp, verifyOtp, fetchBookings, fetchBookingDetail,
    refreshMe, logout, resetOtp, init,
  }
}, {
  persist: false, // managed manually via localStorage for token security
})
