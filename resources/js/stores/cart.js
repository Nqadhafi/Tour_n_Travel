import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

/**
 * Cart Store — session-based via X-Cart-Session header
 * Items synced with server, local state is authoritative UI source.
 */
export const useCartStore = defineStore('cart', () => {
    const items      = ref([])
    const loading    = ref(false)
    const sessionId  = ref(localStorage.getItem('cart_session') || _generateId())

    // Persist session ID
    localStorage.setItem('cart_session', sessionId.value)

    // Axios defaults for all cart requests
    const headers = () => ({ 'X-Cart-Session': sessionId.value })

    // ─── Computed ────────────────────────────────────────────────
    const totalItems  = computed(() => items.value.length)
    const totalPax    = computed(() => items.value.reduce((s, i) => s + i.pax_count, 0))
    const total       = computed(() => items.value.reduce((s, i) => s + i.subtotal, 0))
    const isEmpty     = computed(() => items.value.length === 0)

    // ─── Actions ─────────────────────────────────────────────────

    async function fetchCart() {
        loading.value = true
        try {
            const { data } = await axios.get('/public/cart', { headers: headers() })
            items.value = data.items || []
            // Server may assign us a session id (on first load)
            if (data.session_id && data.session_id !== sessionId.value) {
                sessionId.value = data.session_id
                localStorage.setItem('cart_session', data.session_id)
            }
        } catch (e) {
            console.error('[Cart] fetch failed', e)
        } finally {
            loading.value = false
        }
    }

    async function addItem({ packageId, tierId, travelDate, paxCount }) {
        loading.value = true
        try {
            const { data } = await axios.post('/public/cart', {
                package_id:  packageId,
                tier_id:     tierId,
                travel_date: travelDate,
                pax_count:   paxCount,
            }, { headers: headers() })

            if (data.success) {
                // Refresh from server to get accurate list
                await fetchCart()
            }
            return { success: true, message: data.message }
        } catch (e) {
            const msg = e.response?.data?.message || 'Failed to add item to cart'
            return { success: false, message: msg }
        } finally {
            loading.value = false
        }
    }

    async function updateItem(cartItemId, paxCount) {
        try {
            await axios.put(`/api/public/cart/${cartItemId}`, {
                pax_count: paxCount,
            }, { headers: headers() })
            await fetchCart()
        } catch (e) {
            console.error('[Cart] update failed', e)
        }
    }

    async function removeItem(cartItemId) {
        try {
            await axios.delete(`/api/public/cart/${cartItemId}`, { headers: headers() })
            items.value = items.value.filter(i => i.id !== cartItemId)
        } catch (e) {
            console.error('[Cart] remove failed', e)
        }
    }

    async function clearCart() {
        try {
            await axios.delete('/public/cart', { headers: headers() })
        } catch (e) { /* silent */ }
        items.value = []
    }

    function getSessionId() { return sessionId.value }

    return {
        items, loading, isEmpty,
        totalItems, totalPax, total,
        fetchCart, addItem, updateItem, removeItem, clearCart, getSessionId,
    }
})

function _generateId() {
    return 'c' + Math.random().toString(36).slice(2) + Date.now().toString(36)
}
