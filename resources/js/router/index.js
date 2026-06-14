import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// ─── Lazy-loaded Customer Pages ──────────────────────────────
const HomePage          = () => import('@/pages/customer/HomePage.vue')
const PackagesPage      = () => import('@/pages/customer/PackagesPage.vue')
const PackageDetailPage = () => import('@/pages/customer/PackageDetailPage.vue')
const CartPage          = () => import('@/pages/customer/CartPage.vue')
const CheckoutPage      = () => import('@/pages/customer/CheckoutPage.vue')
const PaymentPage       = () => import('@/pages/customer/PaymentPage.vue')
const SuccessPage       = () => import('@/pages/customer/SuccessPage.vue')
const TrackPage         = () => import('@/pages/customer/TrackPage.vue')
const TrackDetailPage   = () => import('@/pages/customer/TrackDetailPage.vue')
const ContactPage       = () => import('@/pages/customer/ContactPage.vue')
const NotFoundPage      = () => import('@/pages/NotFoundPage.vue')

// ─── Lazy-loaded Admin Pages ──────────────────────────────────
const AdminLayout          = () => import('@/components/admin/AdminLayout.vue')
const AdminLoginPage       = () => import('@/pages/admin/AdminLoginPage.vue')
const DashboardPage        = () => import('@/pages/admin/DashboardPage.vue')
const AdminPackagesPage    = () => import('@/pages/admin/packages/PackagesPage.vue')
const AdminPackageFormPage = () => import('@/pages/admin/packages/PackageFormPage.vue')
const AdminGalleryPage     = () => import('@/pages/admin/packages/GalleryPage.vue')
const AdminCategoriesPage  = () => import('@/pages/admin/CategoriesPage.vue')
const AdminBookingsPage    = () => import('@/pages/admin/bookings/BookingsPage.vue')
const AdminBookingDetail   = () => import('@/pages/admin/bookings/BookingDetailPage.vue')
const AdminCalendarPage    = () => import('@/pages/admin/CalendarPage.vue')
const AdminQuotaPage       = () => import('@/pages/admin/QuotaPage.vue')
const AdminSettingsPage    = () => import('@/pages/admin/SettingsPage.vue')
const AdminServerStatus    = () => import('@/pages/admin/ServerStatusPage.vue')

const routes = [
    // ─── Customer Routes ───────────────────────────────────────
    {
        path: '/',
        component: HomePage,
        meta: { title: 'Home', transition: 'fade' },
    },
    {
        path: '/packages',
        component: PackagesPage,
        meta: { title: 'Tour Packages', transition: 'fade' },
    },
    {
        path: '/packages/:slug',
        component: PackageDetailPage,
        meta: { title: 'Package Detail', transition: 'slide-up' },
    },
    {
        path: '/cart',
        component: CartPage,
        meta: { title: 'Your Cart', transition: 'slide-up' },
    },
    {
        path: '/checkout',
        component: CheckoutPage,
        meta: { title: 'Checkout', transition: 'slide-up' },
    },
    {
        path: '/checkout/payment',
        component: PaymentPage,
        meta: { title: 'Payment', transition: 'slide-up' },
    },
    {
        path: '/checkout/success',
        component: SuccessPage,
        meta: { title: 'Booking Confirmed', transition: 'fade' },
    },
    {
        path: '/track',
        component: TrackPage,
        meta: { title: 'Track My Booking', transition: 'fade' },
    },
    {
        path: '/track/:pin',
        component: TrackDetailPage,
        meta: { title: 'Booking Status', transition: 'slide-up' },
    },
    {
        path: '/contact',
        component: ContactPage,
        meta: { title: 'Contact Us', transition: 'fade' },
    },

    // ─── Admin Routes ───────────────────────────────────────────
    {
        path: '/admin/login',
        component: AdminLoginPage,
        meta: { title: 'Admin Login', layout: 'auth' },
    },
    {
        path: '/admin',
        component: AdminLayout,
        redirect: '/admin/dashboard',
        meta: { requiresAdmin: true },
        children: [
            {
                path: 'dashboard',
                component: DashboardPage,
                meta: { title: 'Dashboard', requiresAdmin: true },
            },
            {
                path: 'packages',
                component: AdminPackagesPage,
                meta: { title: 'Manage Packages', requiresAdmin: true },
            },
            {
                path: 'packages/create',
                component: AdminPackageFormPage,
                meta: { title: 'Create Package', requiresAdmin: true },
            },
            {
                path: 'packages/:id/edit',
                component: AdminPackageFormPage,
                meta: { title: 'Edit Package', requiresAdmin: true },
            },
            {
                path: 'packages/:id/gallery',
                component: AdminGalleryPage,
                meta: { title: 'Gallery Manager', requiresAdmin: true },
            },
            {
                path: 'categories',
                component: AdminCategoriesPage,
                meta: { title: 'Categories', requiresAdmin: true },
            },
            {
                path: 'bookings',
                component: AdminBookingsPage,
                meta: { title: 'Bookings', requiresAdmin: true },
            },
            {
                path: 'bookings/:id',
                component: AdminBookingDetail,
                meta: { title: 'Booking Detail', requiresAdmin: true },
            },
            {
                path: 'calendar',
                component: AdminCalendarPage,
                meta: { title: 'Booking Calendar', requiresAdmin: true },
            },
            {
                path: 'quota',
                component: AdminQuotaPage,
                meta: { title: 'Quota Manager', requiresAdmin: true },
            },
            {
                path: 'settings',
                component: AdminSettingsPage,
                meta: { title: 'Settings', requiresAdmin: true },
            },
            {
                path: 'server-status',
                component: AdminServerStatus,
                meta: { title: 'Server Status', requiresAdmin: true },
            },
        ],
    },

    // ─── 404 ────────────────────────────────────────────────────
    {
        path: '/:pathMatch(.*)*',
        component: NotFoundPage,
        meta: { title: 'Page Not Found' },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition
        if (to.hash) return { el: to.hash, behavior: 'smooth' }
        return { top: 0, behavior: 'smooth' }
    },
})

// ─── Navigation Guards ─────────────────────────────────────────
router.beforeEach(async (to, from, next) => {
    // Set page title
    document.title = to.meta.title
        ? `${to.meta.title} — Putra Tour Organizer`
        : 'Putra Tour Organizer'

    // Admin auth guard
    if (to.meta.requiresAdmin) {
        const authStore = useAuthStore()
        // Load auth state if not yet loaded
        if (!authStore.loaded) {
            await authStore.fetchUser()
        }
        if (!authStore.isAdmin) {
            return next('/admin/login')
        }
    }

    next()
})

export default router
