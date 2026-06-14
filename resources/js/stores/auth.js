import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useAuthStore = defineStore('auth', () => {
    const user   = ref(null)
    const token  = ref(localStorage.getItem('admin_token') || null)
    const loaded = ref(false)

    const isAdmin       = computed(() => !!user.value && user.value.role === 'admin')
    const isLoggedIn    = computed(() => !!user.value)

    // Set Axios auth header
    function setAuthHeader(t) {
        if (t) {
            axios.defaults.headers.common['Authorization'] = `Bearer ${t}`
        } else {
            delete axios.defaults.headers.common['Authorization']
        }
    }

    // Initialize auth from stored token
    if (token.value) {
        setAuthHeader(token.value)
    }

    async function fetchUser() {
        if (!token.value) {
            loaded.value = true
            return
        }
        try {
            const { data } = await axios.get('/admin/me')
            user.value = data.user
        } catch {
            // Token invalid, clear it
            logout()
        } finally {
            loaded.value = true
        }
    }

    async function login(credentials) {
        const { data } = await axios.post('/admin/login', credentials)
        token.value = data.token
        user.value  = data.user
        localStorage.setItem('admin_token', token.value)
        setAuthHeader(token.value)
    }

    function logout() {
        user.value  = null
        token.value = null
        loaded.value = true
        localStorage.removeItem('admin_token')
        setAuthHeader(null)
        // Try to invalidate server-side
        axios.post('/admin/logout').catch(() => {})
    }

    return { user, token, loaded, isAdmin, isLoggedIn, fetchUser, login, logout }
})
