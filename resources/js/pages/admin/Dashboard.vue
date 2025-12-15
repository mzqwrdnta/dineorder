<template>
    <div class="dashboard-page">
        <!-- Overview Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary">💰</div>
                <div class="stat-content">
                    <h3>Pendapatan Hari Ini</h3>
                    <div class="stat-value">{{ formatPrice(stats.today?.revenue || 0) }}</div>
                    <div class="stat-meta text-primary">{{ stats.today?.orders || 0 }} Pesanan</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-success">✅</div>
                <div class="stat-content">
                    <h3>Pesanan Selesai</h3>
                    <div class="stat-value">{{ stats.today?.completed_orders || 0 }}</div>
                    <div class="stat-meta">Hari Ini</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-warning">⏳</div>
                <div class="stat-content">
                    <h3>Pesanan Menunggu</h3>
                    <div class="stat-value">{{ stats.today?.pending_orders || 0 }}</div>
                    <div class="stat-meta">Perlu Tindakan</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-info">🍔</div>
                <div class="stat-content">
                    <h3>Menu Tersedia</h3>
                    <div class="stat-value">{{ stats.inventory?.available_menu_items || 0 }}</div>
                    <div class="stat-meta">dari {{ stats.inventory?.total_menu_items || 0 }} Total</div>
                </div>
            </div>
        </div>

        <!-- Tables Status -->
        <div class="section-container mt-8">
            <h2 class="section-title">Status Meja</h2>
            <div class="tables-grid">
                <div class="table-stat bg-success-50 text-success-600">
                    <span class="text-xl font-bold">{{ stats.tables?.available || 0 }}</span>
                    <span>Kosong</span>
                </div>
                <div class="table-stat bg-error-50 text-error-600">
                    <span class="text-xl font-bold">{{ stats.tables?.occupied || 0 }}</span>
                    <span>Terisi</span>
                </div>
                <div class="table-stat bg-warning-50 text-warning-600">
                    <span class="text-xl font-bold">{{ stats.tables?.reserved || 0 }}</span>
                    <span>Reservasi</span>
                </div>
                <div class="table-stat bg-neutral-100 text-neutral-600">
                    <span class="text-xl font-bold">{{ stats.tables?.total || 0 }}</span>
                    <span>Total</span>
                </div>
            </div>
        </div>

        <!-- Two Column Section -->
        <div class="grid-2-col mt-8">
            <!-- Recent Orders -->
            <div class="card p-0">
                <div class="card-header">
                    <h3>Pesanan Terbaru</h3>
                    <router-link :to="{ name: 'admin-orders' }" class="text-sm text-primary">Lihat Semua</router-link>
                </div>
                <div class="list-group">
                    <div 
                        v-for="order in stats.recent_orders" 
                        :key="order.id"
                        class="list-item"
                    >
                        <div class="list-content">
                            <div class="list-title">
                                {{ order.order_number }}
                                <span class="text-xs text-neutral-500">Meja {{ order.table?.table_number }}</span>
                            </div>
                            <div class="text-sm text-neutral-500">{{ formatDateTime(order.created_at) }}</div>
                        </div>
                        <span class="badge" :class="getStatusBadge(order.status)">
                            {{ order.status }}
                        </span>
                    </div>
                    <div v-if="!stats.recent_orders?.length" class="empty-list">
                        Belum ada pesanan hari ini
                    </div>
                </div>
            </div>

            <!-- Popular Items -->
            <div class="card p-0">
                <div class="card-header">
                    <h3>Menu Terlaris Bulan Ini</h3>
                </div>
                <div class="list-group">
                    <div 
                        v-for="(item, index) in stats.popular_items" 
                        :key="item.id"
                        class="list-item"
                    >
                        <div class="list-rank">#{{ index + 1 }}</div>
                        <div class="list-content">
                            <div class="list-title">{{ item.name }}</div>
                            <div class="text-sm text-primary">{{ formatPrice(item.price) }}</div>
                        </div>
                        <div class="list-stat">
                            {{ item.order_count }}x
                        </div>
                    </div>
                    <div v-if="!stats.popular_items?.length" class="empty-list">
                        Belum ada data penjualan
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminDashboard',
    setup() {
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
                preparing: 'badge-primary',
                ready: 'badge-success',
                served: 'badge-success',
                completed: 'badge-success',
                cancelled: 'badge-error',
            };
            return badges[status] || 'badge-primary';
        };

        onMounted(() => {
            fetchStats();
        });

        return {
            stats,
            isLoading,
            formatPrice,
            formatDateTime,
            getStatusBadge,
        };
    },
};
</script>

<style scoped>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: 1.5rem;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 1.25rem;
    transition: transform var(--transition-normal);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-icon {
    width: 3rem;
    height: 3rem;
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bg-primary { background: var(--primary-100); color: var(--primary-600); }
.bg-success { background: var(--success-100); color: var(--success-600); }
.bg-warning { background: var(--warning-100); color: var(--warning-600); }
.bg-info { background: var(--info-100); color: var(--info-600); }

.stat-content h3 {
    font-size: 0.875rem;
    color: var(--neutral-500);
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--neutral-900);
    line-height: 1.2;
}

.stat-meta {
    font-size: 0.75rem;
    color: var(--neutral-500);
    margin-top: 0.25rem;
}

.text-primary { color: var(--primary-600); }

.section-container {
    background: white;
    border-radius: var(--radius-xl);
    padding: 1.5rem;
    box-shadow: var(--shadow);
}

.section-title {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--neutral-800);
}

.tables-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.table-stat {
    padding: 1rem;
    border-radius: var(--radius-lg);
    text-align: center;
    display: flex;
    flex-direction: column;
}

.grid-2-col {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
}

.mt-8 { margin-top: 2rem; }
.card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--neutral-100);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 1rem;
    font-weight: 600;
}

.list-group {
    display: flex;
    flex-direction: column;
}

.list-item {
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-bottom: 1px solid var(--neutral-50);
}

.list-item:last-child {
    border-bottom: none;
}

.list-rank {
    width: 2rem;
    font-weight: 700;
    color: var(--neutral-400);
    font-size: 0.875rem;
}

.list-content {
    flex: 1;
}

.list-title {
    font-weight: 500;
    margin-bottom: 0.125rem;
}

.list-stat {
    font-weight: 600;
    color: var(--neutral-700);
}

.empty-list {
    padding: 2rem;
    text-align: center;
    color: var(--neutral-500);
    font-size: 0.875rem;
}

.text-sm { font-size: 0.875rem; }
.text-xs { font-size: 0.75rem; }
.text-neutral-500 { color: var(--neutral-500); }
</style>
