<template>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">🍽️</div>
                    <span class="logo-text">DineOrder</span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <router-link :to="{ name: 'admin-dashboard' }" class="nav-link">
                    <div class="nav-icon-wrapper mint">
                        <span class="nav-icon">📊</span>
                    </div>
                    <span class="nav-label">Dashboard</span>
                </router-link>
                <router-link :to="{ name: 'admin-orders' }" class="nav-link">
                    <div class="nav-icon-wrapper peach">
                        <span class="nav-icon">🔔</span>
                    </div>
                    <span class="nav-label">Pesanan</span>
                </router-link>
                <router-link :to="{ name: 'admin-tables' }" class="nav-link">
                    <div class="nav-icon-wrapper lavender">
                        <span class="nav-icon">🪑</span>
                    </div>
                    <span class="nav-label">Meja</span>
                </router-link>
                <div class="nav-divider"></div>
                <router-link :to="{ name: 'admin-categories' }" class="nav-link">
                    <div class="nav-icon-wrapper yellow">
                        <span class="nav-icon">📑</span>
                    </div>
                    <span class="nav-label">Kategori</span>
                </router-link>
                <router-link :to="{ name: 'admin-menu' }" class="nav-link">
                    <div class="nav-icon-wrapper pink">
                        <span class="nav-icon">🍔</span>
                    </div>
                    <span class="nav-label">Menu</span>
                </router-link>
                <div class="nav-divider"></div>
                <router-link :to="{ name: 'admin-settings' }" class="nav-link">
                    <div class="nav-icon-wrapper gray">
                        <span class="nav-icon">⚙️</span>
                    </div>
                    <span class="nav-label">Pengaturan</span>
                </router-link>
            </nav>

            <div class="sidebar-footer">
                <button @click="handleLogout" class="logout-btn">
                    <span class="nav-icon">🚪</span>
                    <span>Logout</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <div class="header-left">
                    <h2 class="page-title">{{ currentPageTitle }}</h2>
                    <p class="page-subtitle">{{ currentPageSubtitle }}</p>
                </div>
                <div class="header-right">
                    <div class="date-badge">
                        <span class="date-icon">📅</span>
                        <span>{{ formattedDate }}</span>
                    </div>
                    <div class="user-profile">
                        <div class="avatar">
                            {{ userInitial }}
                        </div>
                        <div class="user-info">
                            <span class="username">{{ user?.name || 'Admin' }}</span>
                            <span class="user-role">Administrator</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-wrapper">
                <router-view v-slot="{ Component }">
                    <transition name="fade" mode="out-in">
                        <component :is="Component" />
                    </transition>
                </router-view>
            </div>
        </main>
    </div>
</template>

<script>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { storeToRefs } from 'pinia';

export default {
    name: 'AdminLayout',
    setup() {
        const route = useRoute();
        const router = useRouter();
        const authStore = useAuthStore();
        const { user } = storeToRefs(authStore);

        const currentPageTitle = computed(() => {
            const map = {
                'admin-dashboard': 'Overview',
                'admin-orders': 'Kelola Pesanan',
                'admin-tables': 'Manajemen Meja',
                'admin-categories': 'Kategori Menu',
                'admin-menu': 'Daftar Menu',
                'admin-settings': 'Pengaturan',
            };
            return map[route.name] || 'Admin Portal';
        });

        const currentPageSubtitle = computed(() => {
            const map = {
                'admin-dashboard': 'Pantau performa restoran Anda',
                'admin-orders': 'Kelola pesanan pelanggan',
                'admin-tables': 'Atur meja restoran',
                'admin-categories': 'Kelola kategori menu',
                'admin-menu': 'Kelola daftar menu',
                'admin-settings': 'Atur pajak dan pengaturan restoran',
            };
            return map[route.name] || 'Selamat datang di panel admin';
        });

        const formattedDate = computed(() => {
            return new Date().toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        });

        const userInitial = computed(() => {
            return user.value?.name?.charAt(0).toUpperCase() || 'A';
        });

        const handleLogout = async () => {
            if (confirm('Apakah anda yakin ingin keluar?')) {
                await authStore.logout();
                router.push({ name: 'admin-login' });
            }
        };

        return {
            user,
            userInitial,
            currentPageTitle,
            currentPageSubtitle,
            formattedDate,
            handleLogout,
        };
    },
};
</script>

<style scoped>
.admin-layout {
    display: flex;
    min-height: 100vh;
    background: var(--bg-yellow);
}

/* Sidebar - Memphis Style */
.sidebar {
    width: 280px;
    background: white;
    border-right: 3px solid #1a1a1a;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 50;
}

.sidebar-header {
    padding: 1.5rem;
    border-bottom: 3px solid #1a1a1a;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.logo-icon {
    width: 48px;
    height: 48px;
    background: var(--bg-yellow);
    border-radius: 1rem;
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.logo-text {
    font-size: 1.375rem;
    font-weight: 900;
    color: var(--bg-coral);
}

.sidebar-nav {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex: 1;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    padding: 0.75rem 1rem;
    border-radius: 0.875rem;
    color: #525252;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.15s ease;
    border: 2px solid transparent;
}

.nav-link:hover {
    background: var(--bg-yellow);
    color: #1a1a1a;
    border-color: #1a1a1a;
}

.nav-link.router-link-active {
    background: var(--bg-coral);
    color: white;
    border: 2px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
}

.nav-icon-wrapper {
    width: 40px;
    height: 40px;
    border-radius: 0.75rem;
    border: 2px solid #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
}

.nav-icon-wrapper.mint {
    background: var(--bg-cyan);
}

.nav-icon-wrapper.peach {
    background: var(--bg-coral);
}

.nav-icon-wrapper.lavender {
    background: var(--bg-purple);
}

.nav-icon-wrapper.yellow {
    background: var(--bg-yellow);
}

.nav-icon-wrapper.pink {
    background: var(--bg-pink);
}

.nav-icon-wrapper.gray {
    background: #e5e5e5;
}

.nav-icon {
    font-size: 1.25rem;
}

.nav-label {
    font-size: 0.9375rem;
}

.nav-divider {
    height: 2px;
    background: #e5e5e5;
    margin: 0.75rem 0;
}

.sidebar-footer {
    padding: 1rem;
    border-top: 3px solid #1a1a1a;
}

.logout-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 0.875rem;
    background: white;
    color: var(--bg-coral);
    font-weight: 800;
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    cursor: pointer;
    transition: all 0.15s ease;
}

.logout-btn:hover {
    background: var(--bg-coral);
    color: white;
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0 0 #1a1a1a;
}

.main-content {
    flex: 1;
    margin-left: 280px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Header - Memphis Style */
.top-header {
    height: auto;
    min-height: 80px;
    background: white;
    border-bottom: 3px solid #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 2rem;
    position: sticky;
    top: 0;
    z-index: 40;
}

.header-left {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 900;
    color: #1a1a1a;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 0.875rem;
    font-weight: 600;
    color: #737373;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.date-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--bg-yellow);
    border: 2px solid #1a1a1a;
    border-radius: 2rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: #1a1a1a;
}

.date-icon {
    font-size: 1rem;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    padding: 0.5rem;
    padding-right: 1rem;
    background: white;
    border-radius: 2rem;
    border: 2px solid #1a1a1a;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--bg-cyan);
    border: 2px solid #1a1a1a;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 1rem;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.username {
    font-size: 0.9375rem;
    font-weight: 800;
    color: #1a1a1a;
}

.user-role {
    font-size: 0.75rem;
    color: var(--neutral-500);
}

.content-wrapper {
    flex: 1;
    padding: 2rem;
    overflow-y: auto;
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease, transform 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(10px);
}
</style>
