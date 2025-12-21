import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import { createPinia } from 'pinia';
import App from './App.vue';
import axios from 'axios';
import { useAuthStore } from './stores/auth';
import '../css/app.css';

// Configure axios
axios.defaults.baseURL = '';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.withCredentials = true;

// Get CSRF token
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

// Routes
const routes = [
    // Customer Routes
    {
        path: '/',
        name: 'home',
        component: () => import('./pages/Home.vue'),
    },
    {
        path: '/order/:tableNumber',
        name: 'order',
        component: () => import('./pages/OrderPage.vue'),
        props: true,
    },
    {
        path: '/order/:tableNumber/checkout',
        name: 'checkout',
        component: () => import('./pages/Checkout.vue'),
        props: true,
    },
    {
        path: '/track/:orderNumber',
        name: 'track-order',
        component: () => import('./pages/TrackOrder.vue'),
        props: true,
    },

    // Admin Login (no auth required)
    {
        path: '/admin/login',
        name: 'admin-login',
        component: () => import('./pages/admin/Login.vue'),
        meta: { guest: true },
    },

    // Admin Routes (auth required)
    {
        path: '/admin',
        component: () => import('./layouts/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'admin-dashboard',
                component: () => import('./pages/admin/Dashboard.vue'),
            },
            {
                path: 'categories',
                name: 'admin-categories',
                component: () => import('./pages/admin/Categories.vue'),
            },
            {
                path: 'menu',
                name: 'admin-menu',
                component: () => import('./pages/admin/MenuItems.vue'),
            },
            {
                path: 'tables',
                name: 'admin-tables',
                component: () => import('./pages/admin/Tables.vue'),
            },
            {
                path: 'orders',
                name: 'admin-orders',
                component: () => import('./pages/admin/Orders.vue'),
            },
            {
                path: 'settings',
                name: 'admin-settings',
                component: () => import('./pages/admin/Settings.vue'),
            },
        ],
    },

    // 404
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('./pages/NotFound.vue'),
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }
        return { top: 0 };
    },
});

// Create pinia first
const pinia = createPinia();

// Navigation guard for auth
router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore(pinia);

    // Check auth status if not loaded yet
    if (authStore.isLoading) {
        await authStore.checkAuth();
    }

    // If route requires auth
    if (to.matched.some(record => record.meta.requiresAuth)) {
        if (!authStore.isAuthenticated) {
            next({ name: 'admin-login', query: { redirect: to.fullPath } });
            return;
        }
    }

    // If route is for guests only (login page)
    if (to.matched.some(record => record.meta.guest)) {
        if (authStore.isAuthenticated) {
            next({ name: 'admin-dashboard' });
            return;
        }
    }

    next();
});

// Create app
const app = createApp(App);

// Use plugins
app.use(pinia);
app.use(router);

// Global properties
app.config.globalProperties.$axios = axios;

// Mount
app.mount('#app');
