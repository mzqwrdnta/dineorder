<template>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                   🍽️ DineOrder
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <router-link :to="{ name: 'admin-dashboard' }" class="nav-link">
                    <span class="nav-icon">📊</span>
                    Dashboard
                </router-link>
                <router-link :to="{ name: 'admin-orders' }" class="nav-link">
                    <span class="nav-icon">🔔</span>
                    Pesanan
                </router-link>
                <router-link :to="{ name: 'admin-tables' }" class="nav-link">
                    <span class="nav-icon">🪑</span>
                    Meja
                </router-link>
                <div class="nav-divider"></div>
                <router-link :to="{ name: 'admin-categories' }" class="nav-link">
                    <span class="nav-icon">📑</span>
                    Kategori
                </router-link>
                <router-link :to="{ name: 'admin-menu' }" class="nav-link">
                    <span class="nav-icon">🍔</span>
                    Menu
                </router-link>
            </nav>

            <div class="sidebar-footer">
                <button @click="handleLogout" class="nav-link logout-btn">
                    <span class="nav-icon">🚪</span>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <div class="header-left">
                    <h2 class="page-title">{{ currentPageTitle }}</h2>
                </div>
                <div class="header-right">
                    <div class="user-profile">
                        <div class="avatar">
                            {{ userInitial }}
                        </div>
                        <span class="username">{{ user?.name || 'Admin' }}</span>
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
            };
            return map[route.name] || 'Admin Portal';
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
            handleLogout,
        };
    },
};
</script>

<style scoped>
.admin-layout {
    display: flex;
    min-height: 100vh;
    background-color: var(--neutral-50);
}

.sidebar {
    width: 260px;
    background-color: white;
    border-right: 1px solid var(--neutral-200);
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
    border-bottom: 1px solid var(--neutral-100);
}

.logo {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-600);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.sidebar-nav {
    padding: 1.5rem 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex: 1;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: var(--radius);
    color: var(--neutral-600);
    font-weight: 500;
    text-decoration: none;
    transition: all var(--transition-fast);
}

.nav-link:hover {
    background-color: var(--neutral-50);
    color: var(--primary-600);
}

.nav-link.router-link-active {
    background-color: var(--primary-50);
    color: var(--primary-700);
}

.nav-icon {
    font-size: 1.25rem;
}

.nav-divider {
    height: 1px;
    background-color: var(--neutral-200);
    margin: 0.5rem 0;
}

.sidebar-footer {
    padding: 1rem;
    border-top: 1px solid var(--neutral-100);
}

.logout-btn {
    width: 100%;
    color: var(--error-600);
}

.logout-btn:hover {
    background-color: var(--error-50);
    color: var(--error-700);
}

.main-content {
    flex: 1;
    margin-left: 260px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.top-header {
    height: 64px;
    background-color: white;
    border-bottom: 1px solid var(--neutral-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 2rem;
    position: sticky;
    top: 0;
    z-index: 40;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--neutral-800);
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: var(--primary-100);
    color: var(--primary-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.username {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--neutral-700);
}

.content-wrapper {
    flex: 1;
    padding: 2rem;
    overflow-y: auto;
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
