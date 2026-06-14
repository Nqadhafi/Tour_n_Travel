// composables/useApi.js — Centralized API composable

import { ref } from 'vue'
import axios from 'axios'

export function useApi() {
  const loading = ref(false)
  const error   = ref(null)

  async function get(url, params = {}) {
    loading.value = true
    error.value   = null
    try {
      const res = await axios.get(url, { params })
      return { success: true, data: res.data }
    } catch (err) {
      error.value = err.response?.data?.message || 'Request failed'
      return { success: false, error: error.value }
    } finally {
      loading.value = false
    }
  }

  async function post(url, data = {}, config = {}) {
    loading.value = true
    error.value   = null
    try {
      const res = await axios.post(url, data, config)
      return { success: true, data: res.data }
    } catch (err) {
      error.value = err.response?.data?.message || 'Request failed'
      return { success: false, error: error.value, errors: err.response?.data?.errors }
    } finally {
      loading.value = false
    }
  }

  return { loading, error, get, post }
}
