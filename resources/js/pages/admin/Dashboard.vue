<template>
    <div class="dashboard-page">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-content">
                <div class="welcome-emoji">👋</div>
                <div>
                    <h2 class="welcome-title">Halo, {{ user?.name || 'Admin' }}!</h2>
                    <p class="welcome-subtitle">Selamat datang kembali. Berikut ringkasan restoran Anda hari ini.</p>
                </div>
            </div>
            <div class="welcome-decoration">
                <div class="deco-shape shape-1"></div>
                <div class="deco-shape shape-2"></div>
                <div class="deco-shape shape-3"></div>
            </div>
        </div>

        <!-- Overview Stats -->
        <div class="stats-grid">
            <div class="stat-card stat-mint">
                <div class="stat-icon-wrapper">
                    <span class="stat-emoji">💰</span>
                </div>
                <div class="stat-content">
                    <h3>Pendapatan Hari Ini</h3>
                    <div class="stat-value">{{ formatPrice(stats.today?.revenue || 0) }}</div>
                    <div class="stat-badge success">
                        <span>{{ stats.today?.orders || 0 }} Pesanan</span>
                    </div>
                </div>
            </div>

            <div class="stat-card stat-peach">
                <div class="stat-icon-wrapper">
                    <span class="stat-emoji">✅</span>
                </div>
                <div class="stat-content">
                    <h3>Pesanan Selesai</h3>
                    <div class="stat-value">{{ stats.today?.completed_orders || 0 }}</div>
                    <div class="stat-badge info">
                        <span>Hari Ini</span>
                    </div>
                </div>
            </div>

            <div class="stat-card stat-lavender">
                <div class="stat-icon-wrapper">
                    <span class="stat-emoji">⏳</span>
                </div>
                <div class="stat-content">
                    <h3>Pesanan Menunggu</h3>
                    <div class="stat-value">{{ stats.today?.pending_orders || 0 }}</div>
                    <div class="stat-badge warning">
                        <span>Perlu Tindakan</span>
                    </div>
                </div>
            </div>

            <div class="stat-card stat-yellow">
                <div class="stat-icon-wrapper">
                    <span class="stat-emoji">🍔</span>
                </div>
                <div class="stat-content">
                    <h3>Menu Tersedia</h3>
                    <div class="stat-value">{{ stats.inventory?.available_menu_items || 0 }}</div>
                    <div class="stat-badge neutral">
                        <span>dari {{ stats.inventory?.total_menu_items || 0 }} Total</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Status -->
        <div class="section-container mt-8">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="title-icon">🪑</span>
                    Status Meja
                </h2>
            </div>
            <div class="tables-grid">
                <div class="table-stat available">
                    <div class="table-stat-icon">✨</div>
                    <span class="table-stat-value">{{ stats.tables?.available || 0 }}</span>
                    <span class="table-stat-label">Kosong</span>
                </div>
                <div class="table-stat occupied">
                    <div class="table-stat-icon">🍽️</div>
                    <span class="table-stat-value">{{ stats.tables?.occupied || 0 }}</span>
                    <span class="table-stat-label">Terisi</span>
                </div>
                <div class="table-stat reserved">
                    <div class="table-stat-icon">📅</div>
                    <span class="table-stat-value">{{ stats.tables?.reserved || 0 }}</span>
                    <span class="table-stat-label">Reservasi</span>
                </div>
                <div class="table-stat total">
                    <div class="table-stat-icon">🏠</div>
                    <span class="table-stat-value">{{ stats.tables?.total || 0 }}</span>
                    <span class="table-stat-label">Total</span>
                </div>
            </div>
        </div>

        <!-- Two Column Section -->
        <div class="grid-2-col mt-8">
            <!-- Recent Orders -->
            <div class="card card-orders">
                <div class="card-header">
                    <h3>
                        <span class="header-icon">🔔</span>
                        Pesanan Terbaru
                    </h3>
                    <router-link :to="{ name: 'admin-orders' }" class="view-all-link">
                        Lihat Semua →
                    </router-link>
                </div>
                <div class="list-group">
                    <div 
                        v-for="order in stats.recent_orders" 
                        :key="order.id"
                        class="list-item"
                    >
                        <div class="order-info">
                            <div class="order-number">{{ order.order_number }}</div>
                            <div class="order-meta">
                                <span class="table-badge">🪑 Meja {{ order.table?.table_number }}</span>
                                <span class="order-time">{{ formatDateTime(order.created_at) }}</span>
                            </div>
                        </div>
                        <span class="badge" :class="getStatusBadge(order.status)">
                            {{ getStatusLabel(order.status) }}
                        </span>
                    </div>
                    <div v-if="!stats.recent_orders?.length" class="empty-list">
                        <div class="empty-icon">📭</div>
                        <p>Belum ada pesanan hari ini</p>
                    </div>
                </div>
            </div>

            <!-- Popular Items -->
            <div class="card card-popular">
                <div class="card-header">
                    <h3>
                        <span class="header-icon">🏆</span>
                        Menu Terlaris Bulan Ini
                    </h3>
                </div>
                <div class="list-group">
                    <div 
                        v-for="(item, index) in stats.popular_items" 
                        :key="item.id"
                        class="list-item popular-item"
                    >
                        <div class="rank-badge" :class="getRankClass(index)">
                            {{ index + 1 }}
                        </div>
                        <div class="item-content">
                            <div class="item-name">{{ item.name }}</div>
                            <div class="item-price">{{ formatPrice(item.price) }}</div>
                        </div>
                        <div class="order-count">
                            <span class="count-value">{{ item.order_count }}</span>
                            <span class="count-label">terjual</span>
                        </div>
                    </div>
                    <div v-if="!stats.popular_items?.length" class="empty-list">
                        <div class="empty-icon">📊</div>
                        <p>Belum ada data penjualan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useAuthStore } from '../../stores/auth';
import axios from 'axios';

export default {
    name: 'AdminDashboard',
    setup() {
        const authStore = useAuthStore();
        const { user } = storeToRefs(authStore);
        const stats = ref({});
        const isLoading = ref(true);

        const fetchStats = async () => {
            try {
                const response = await axios.get('/api/admin/dashboard');
                if (response.data.success) {
                    stats.value = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch dashboard stats:', error);
            } finally {
                isLoading.value = false;
            }
        };

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const formatDateTime = (dateString) => {
            const date = new Date(dateString);
            return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        };

        const getStatusBadge = (status) => {
             const badges = {
                pending: 'badge-warning',
                confirmed: 'badge-info',
                preparing: 'badge-accent',
                ready: 'badge-success',
                served: 'badge-success',
                completed: 'badge-success',
                cancelled: 'badge-error',
            };
            return badges[status] || 'badge-primary';
        };

        const getStatusLabel = (status) => {
            const labels = {
                pending: 'Menunggu',
                confirmed: 'Dikonfirmasi',
                preparing: 'Diproses',
                ready: 'Siap',
                served: 'Disajikan',
                completed: 'Selesai',
                cancelled: 'Dibatalkan',
            };
            return labels[status] || status;
        };

        const getRankClass = (index) => {
            const classes = ['rank-gold', 'rank-silver', 'rank-bronze'];
            return classes[index] || 'rank-default';
        };

        onMounted(() => {
            fetchStats();
        });

        return {
            user,
            stats,
            isLoading,
            formatPrice,
            formatDateTime,
            getStatusBadge,
            getStatusLabel,
            getRankClass,
        };
    },
};
</script>

<style scoped>
.dashboard-page {
    /* Background pattern */
}

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, var(--primary-400) 0%, var(--secondary-400) 100%);
    border-radius: var(--radius-2xl);
    padding: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 2rem;
}

.welcome-content {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    position: relative;
    z-index: 1;
}

.welcome-emoji {
    font-size: 3rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 1rem;
    border-radius: var(--radius-xl);
}

.welcome-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.welcome-subtitle {
    opacity: 0.9;
    font-size: 1rem;
}

.welcome-decoration {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.deco-shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
}

.shape-1 {
    width: 200px;
    height: 200px;
    right: -50px;
    top: -50px;
}

.shape-2 {
    width: 100px;
    height: 100px;
    right: 150px;
    bottom: -30px;
}

.shape-3 {
    width: 60px;
    height: 60px;
    right: 300px;
    top: 10px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: var(--radius-2xl);
    padding: 1.75rem;
    box-shadow: var(--shadow-card);
    display: flex;
    align-items: flex-start;
    gap: 1.25rem;
    transition: transform var(--transition-normal), box-shadow var(--transition-normal);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    border-radius: var(--radius-2xl) var(--radius-2xl) 0 0;
}

.stat-mint::before {
    background: linear-gradient(90deg, var(--primary-400) 0%, var(--primary-500) 100%);
}

.stat-peach::before {
    background: linear-gradient(90deg, var(--accent-400) 0%, var(--accent-500) 100%);
}

.stat-lavender::before {
    background: linear-gradient(90deg, var(--secondary-400) 0%, var(--secondary-500) 100%);
}

.stat-yellow::before {
    background: linear-gradient(90deg, var(--tertiary-400) 0%, var(--tertiary-500) 100%);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
}

.stat-icon-wrapper {
    width: 56px;
    height: 56px;
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-mint .stat-icon-wrapper {
    background: linear-gradient(135deg, var(--primary-100) 0%, var(--primary-200) 100%);
}

.stat-peach .stat-icon-wrapper {
    background: linear-gradient(135deg, var(--accent-100) 0%, var(--accent-200) 100%);
}

.stat-lavender .stat-icon-wrapper {
    background: linear-gradient(135deg, var(--secondary-100) 0%, var(--secondary-200) 100%);
}

.stat-yellow .stat-icon-wrapper {
    background: linear-gradient(135deg, var(--tertiary-100) 0%, var(--tertiary-200) 100%);
}

.stat-emoji {
    font-size: 1.75rem;
}

.stat-content h3 {
    font-size: 0.875rem;
    color: var(--neutral-500);
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--neutral-800);
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.stat-badge {
    display: inline-flex;
    padding: 0.25rem 0.75rem;
    border-radius: var(--radius-full);
    font-size: 0.75rem;
    font-weight: 600;
    margin-top: 0.75rem;
}

.stat-badge.success {
    background: var(--success-100);
    color: var(--success-600);
}

.stat-badge.info {
    background: var(--info-100);
    color: var(--info-600);
}

.stat-badge.warning {
    background: var(--warning-100);
    color: var(--warning-600);
}

.stat-badge.neutral {
    background: var(--neutral-100);
    color: var(--neutral-600);
}

/* Section Container */
.section-container {
    background: white;
    border-radius: var(--radius-2xl);
    padding: 1.75rem;
    box-shadow: var(--shadow-card);
}

.section-header {
    margin-bottom: 1.25rem;
}

.section-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--neutral-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.title-icon {
    font-size: 1.25rem;
}

.tables-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.table-stat {
    padding: 1.25rem;
    border-radius: var(--radius-xl);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    transition: transform var(--transition-normal);
}

.table-stat:hover {
    transform: scale(1.02);
}

.table-stat.available {
    background: linear-gradient(135deg, var(--success-50) 0%, var(--primary-100) 100%);
}

.table-stat.occupied {
    background: linear-gradient(135deg, var(--error-50) 0%, var(--pink-100) 100%);
}

.table-stat.reserved {
    background: linear-gradient(135deg, var(--warning-50) 0%, var(--tertiary-100) 100%);
}

.table-stat.total {
    background: linear-gradient(135deg, var(--neutral-100) 0%, var(--neutral-200) 100%);
}

.table-stat-icon {
    font-size: 1.5rem;
}

.table-stat-value {
    font-size: 2rem;
    font-weight: 800;
    color: var(--neutral-800);
}

.table-stat-label {
    font-size: 0.8125rem;
    color: var(--neutral-600);
    font-weight: 500;
}

/* Two Column Grid */
.grid-2-col {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
}

.mt-8 { margin-top: 2rem; }

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--neutral-100);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--neutral-800);
}

.header-icon {
    font-size: 1.125rem;
}

.view-all-link {
    font-size: 0.875rem;
    color: var(--primary-600);
    font-weight: 600;
    text-decoration: none;
    transition: color var(--transition-fast);
}

.view-all-link:hover {
    color: var(--primary-700);
}

.card.card-orders,
.card.card-popular {
    padding: 0;
}

/* List Group */
.list-group {
    display: flex;
    flex-direction: column;
}

.list-item {
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-bottom: 1px solid var(--neutral-50);
    transition: background var(--transition-fast);
}

.list-item:hover {
    background: var(--neutral-50);
}

.list-item:last-child {
    border-bottom: none;
}

.order-info {
    flex: 1;
}

.order-number {
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 0.375rem;
}

.order-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.8125rem;
    color: var(--neutral-500);
}

.table-badge {
    background: var(--neutral-100);
    padding: 0.125rem 0.5rem;
    border-radius: var(--radius-md);
}

/* Popular Items */
.popular-item {
    gap: 1rem;
}

.rank-badge {
    width: 32px;
    height: 32px;
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.875rem;
}

.rank-gold {
    background: linear-gradient(135deg, #ffd700 0%, #ffb800 100%);
    color: #7c5c00;
}

.rank-silver {
    background: linear-gradient(135deg, #e8e8e8 0%, #c0c0c0 100%);
    color: #555;
}

.rank-bronze {
    background: linear-gradient(135deg, #dda15e 0%, #bc6c25 100%);
    color: white;
}

.rank-default {
    background: var(--neutral-100);
    color: var(--neutral-500);
}

.item-content {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: var(--neutral-800);
    margin-bottom: 0.25rem;
}

.item-price {
    font-size: 0.875rem;
    color: var(--primary-600);
    font-weight: 600;
}

.order-count {
    text-align: right;
}

.count-value {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--neutral-800);
}

.count-label {
    display: block;
    font-size: 0.75rem;
    color: var(--neutral-500);
}

/* Empty State */
.empty-list {
    padding: 3rem;
    text-align: center;
    color: var(--neutral-500);
}

.empty-icon {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
}

.empty-list p {
    font-size: 0.9375rem;
}

/* Responsive */
@media (max-width: 768px) {
    .tables-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .grid-2-col {
        grid-template-columns: 1fr;
    }
    
    .welcome-content {
        flex-direction: column;
        text-align: center;
    }
}
</style>
