import { defineStore } from 'pinia'
import { ref } from 'vue'
import axios from 'axios'

let toastId = 0

export const useUiStore = defineStore('ui', () => {
    const toasts         = ref([])
    const sidebarOpen    = ref(false)
    const cartDrawerOpen = ref(false)
    const modalStack     = ref([])
    const siteSettings   = ref(null)
    const settingsLoaded = ref(false)

    // ─── Toast ───────────────────────────────────────────────────

    function addToast({ type = 'info', title = '', message, duration = 4000 }) {
        const id = ++toastId
        toasts.value.push({ id, type, title, message })
        if (duration > 0) {
            setTimeout(() => removeToast(id), duration)
        }
        return id
    }

    function removeToast(id) {
        const index = toasts.value.findIndex(t => t.id === id)
        if (index !== -1) toasts.value.splice(index, 1)
    }

    function toast(message, type = 'info', title = '') {
        return addToast({ type, title, message })
    }

    function toastSuccess(message, title = '') { return toast(message, 'success', title) }
    function toastError(message, title = '')   { return toast(message, 'error', title) }
    function toastWarning(message, title = '') { return toast(message, 'warning', title) }
    function toastInfo(message, title = '')    { return toast(message, 'info', title) }

    // ─── Sidebar (Admin) ─────────────────────────────────────────

    function toggleSidebar() { sidebarOpen.value = !sidebarOpen.value }
    function closeSidebar()  { sidebarOpen.value = false }

    // ─── Cart Drawer (Customer) ───────────────────────────────────

    function openCartDrawer()   { cartDrawerOpen.value = true }
    function closeCartDrawer()  { cartDrawerOpen.value = false }
    function toggleCartDrawer() { cartDrawerOpen.value = !cartDrawerOpen.value }

    // ─── Modal Stack ─────────────────────────────────────────────

    function openModal(name) { modalStack.value.push(name) }
    function closeModal(name) {
        const index = modalStack.value.lastIndexOf(name)
        if (index !== -1) modalStack.value.splice(index, 1)
    }
    function closeAllModals()  { modalStack.value = [] }
    function isModalOpen(name) { return modalStack.value.includes(name) }

    // ─── Site Settings (public) ───────────────────────────────────

    async function fetchSiteSettings() {
        if (settingsLoaded.value) return
        try {
            const res = await axios.get('/public/settings/public')
            siteSettings.value   = res.data.data
            settingsLoaded.value = true
            if (res.data.data?.app_name) {
                document.title = res.data.data.app_name
            }
        } catch (e) {
            siteSettings.value = { app_name: 'Putra Tour Organizer' }
        }
    }

    return {
        toasts, sidebarOpen, cartDrawerOpen, modalStack,
        siteSettings, settingsLoaded,
        addToast, removeToast, toast,
        toastSuccess, toastError, toastWarning, toastInfo,
        toggleSidebar, closeSidebar,
        openCartDrawer, closeCartDrawer, toggleCartDrawer,
        openModal, closeModal, closeAllModals, isModalOpen,
        fetchSiteSettings,
    }
})
