<template>
    <div class="admin-page">
        <div class="page-header">
            <div>
                <h1>Pesanan</h1>
                <p class="page-subtitle">Kelola semua pesanan pelanggan</p>
            </div>
            <div class="header-actions">
                <select v-model="filterStatus" class="form-input form-select">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu</option>
                    <option value="confirmed">Dikonfirmasi</option>
                    <option value="preparing">Sedang Dimasak</option>
                    <option value="ready">Siap</option>
                    <option value="served">Disajikan</option>
                    <option value="completed">Selesai</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
                <button class="btn btn-outline" @click="fetchOrders">
                    🔄 Refresh
                </button>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
        </div>

        <!-- Orders List -->
        <div v-else class="orders-list">
            <div 
                v-for="order in filteredOrders" 
                :key="order.id"
                class="order-card"
                :class="order.status"
            >
                <div class="order-header">
                    <div class="order-main-info">
                        <h3 class="order-number">{{ order.order_number }}</h3>
                        <span class="order-table">🪑 Meja {{ order.table?.table_number }}</span>
                    </div>
                    <div class="order-status-badges">
                        <span class="badge" :class="getStatusBadge(order.status)">
                            {{ getStatusLabel(order.status) }}
                        </span>
                        <span 
                            class="badge" 
                            :class="order.payment_status === 'paid' ? 'badge-success' : 'badge-warning'"
                        >
                            {{ order.payment_status === 'paid' ? '💰 Lunas' : '⏳ Belum Bayar' }}
                        </span>
                    </div>
                </div>

                <div class="order-items">
                    <div 
                        v-for="item in order.items" 
                        :key="item.id"
                        class="order-item"
                    >
                        <span class="item-qty">{{ item.quantity }}x</span>
                        <span class="item-name">{{ item.menu_item_name }}</span>
                        <span class="item-price">{{ formatPrice(item.subtotal) }}</span>
                    </div>
                </div>

                <div class="order-summary">
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>{{ formatPrice(order.subtotal) }}</span>
                    </div>
                    <div class="summary-item">
                        <span>Pajak</span>
                        <span>{{ formatPrice(order.tax) }}</span>
                    </div>
                    <div class="summary-item total">
                        <span>Total</span>
                        <span>{{ formatPrice(order.total) }}</span>
                    </div>
                </div>

                <div class="order-meta">
                    <span class="order-time">
                        🕐 {{ formatDateTime(order.created_at) }}
                    </span>
                    <span v-if="order.customer_name" class="order-customer">
                        👤 {{ order.customer_name }}
                    </span>
                </div>

                <div class="order-notes" v-if="order.notes">
                    <strong>Catatan:</strong> {{ order.notes }}
                </div>

                <div class="order-actions">
                    <!-- Status Actions -->
                    <div class="status-actions" v-if="order.status !== 'completed' && order.status !== 'cancelled'">
                        <button 
                            v-if="order.status === 'pending'"
                            class="btn btn-sm btn-primary"
                            @click="updateOrderStatus(order, 'confirmed')"
                        >
                            ✓ Konfirmasi
                        </button>
                        <button 
                            v-if="order.status === 'confirmed'"
                            class="btn btn-sm btn-primary"
                            @click="updateOrderStatus(order, 'preparing')"
                        >
                            👨‍🍳 Mulai Masak
                        </button>
                        <button 
                            v-if="order.status === 'preparing'"
                            class="btn btn-sm btn-primary"
                            @click="updateOrderStatus(order, 'ready')"
                        >
                            🔔 Siap
                        </button>
                        <button 
                            v-if="order.status === 'ready'"
                            class="btn btn-sm btn-primary"
                            @click="updateOrderStatus(order, 'served')"
                        >
                            🍽️ Disajikan
                        </button>
                        <button 
                            v-if="order.status === 'served'"
                            class="btn btn-sm btn-success"
                            @click="updateOrderStatus(order, 'completed')"
                        >
                            ✓ Selesai
                        </button>
                        <button 
                            class="btn btn-sm btn-outline"
                            @click="updateOrderStatus(order, 'cancelled')"
                        >
                            ✕ Batal
                        </button>
                    </div>

                    <!-- Payment Actions -->
                    <div class="payment-actions" v-if="order.payment_status === 'unpaid'">
                        <button 
                            class="btn btn-sm btn-success"
                            @click="updatePayment(order)"
                        >
                            💰 Tandai Lunas
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && filteredOrders.length === 0" class="empty-state">
            <div class="empty-state-icon">📋</div>
            <h3 class="empty-state-title">Tidak ada pesanan</h3>
            <p class="empty-state-description">
                {{ filterStatus ? 'Tidak ada pesanan dengan status ini' : 'Belum ada pesanan masuk' }}
            </p>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted, inject } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminOrders',
    setup() {
        const showToast = inject('showToast');
        
        const orders = ref([]);
        const isLoading = ref(true);
        const filterStatus = ref('');
        let refreshInterval = null;

        const filteredOrders = computed(() => {
            if (!filterStatus.value) {
                return orders.value;
            }
            return orders.value.filter(order => order.status === filterStatus.value);
        });

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const formatDateTime = (dateString) => {
            const date = new Date(dateString);
            return date.toLocaleString('id-ID', {
                day: 'numeric',
                month: 'short',
                hour: '2-digit',
                minute: '2-digit',
            });
        };

        const getStatusLabel = (status) => {
            const labels = {
                pending: '⏳ Menunggu',
                confirmed: '✅ Dikonfirmasi',
                preparing: '👨‍🍳 Dimasak',
                ready: '🔔 Siap',
                served: '🍽️ Disajikan',
                completed: '✓ Selesai',
                cancelled: '✕ Dibatalkan',
            };
            return labels[status] || status;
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

        const fetchOrders = async () => {
            try {
                const response = await axios.get('/api/admin/orders', {
                    params: { today: true }
                });
                if (response.data.success) {
                    orders.value = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch orders:', error);
            } finally {
                isLoading.value = false;
            }
        };

        const updateOrderStatus = async (order, status) => {
            const originalStatus = order.status;
            // Optimistic update
            order.status = status;
            
            try {
                const response = await axios.patch(`/api/admin/orders/${order.id}/status`, { status });
                if (response.data.success) {
                    // Update whole object with server response to get fresh data (like timestamps)
                    const index = orders.value.findIndex(o => o.id === order.id);
                    if (index !== -1) {
                        orders.value[index] = response.data.data;
                    }
                    showToast('Status pesanan diperbarui', 'success');
                }
            } catch (error) {
                // Revert on failure
                order.status = originalStatus;
                console.error('Update status failed:', error);
                showToast(error.response?.data?.message || 'Gagal mengubah status', 'error');
            }
        };

        const updatePayment = async (order) => {
            if (!confirm('Tandai pesanan ini sebagai LUNAS (Cash)?')) return;

            try {
                const response = await axios.patch(`/api/admin/orders/${order.id}/payment`, {
                    payment_status: 'paid',
                    payment_method: 'cash',
                });
                
                if (response.data.success) {
                     // Update order in list
                     const index = orders.value.findIndex(o => o.id === order.id);
                    if (index !== -1) {
                        // Merge or replace
                        orders.value[index].payment_status = 'paid';
                        orders.value[index].payment_method = 'cash';
                    }
                    showToast('Pembayaran ditandai lunas', 'success');
                }
            } catch (error) {
                console.error('Update payment failed:', error);
                showToast(error.response?.data?.message || 'Gagal mengubah status pembayaran', 'error');
            }
        };

        onMounted(() => {
            fetchOrders();
            // Auto refresh every 15 seconds
            refreshInterval = setInterval(fetchOrders, 15000);
        });

        onUnmounted(() => {
            if (refreshInterval) {
                clearInterval(refreshInterval);
            }
        });

        return {
            orders,
            isLoading,
            filterStatus,
            filteredOrders,
            formatPrice,
            formatDateTime,
            getStatusLabel,
            getStatusBadge,
            fetchOrders,
            updateOrderStatus,
            updatePayment,
        };
    },
};
</script>

<style scoped>
.admin-page {
    max-width: 1200px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}

.page-header h1 {
    font-size: 1.75rem;
    margin-bottom: 0.25rem;
}

.page-subtitle {
    color: var(--neutral-500);
}

.header-actions {
    display: flex;
    gap: 0.75rem;
}

.header-actions .form-select {
    width: 180px;
}

.loading-container {
    display: flex;
    justify-content: center;
    padding: 4rem;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.order-card {
    background: white;
    border-radius: var(--radius-xl);
    padding: 1.5rem;
    box-shadow: var(--shadow);
    border-left: 4px solid var(--neutral-300);
    transition: all var(--transition-normal);
}

.order-card:hover {
    box-shadow: var(--shadow-lg);
}

.order-card.pending {
    border-left-color: var(--warning-500);
}

.order-card.confirmed {
    border-left-color: var(--info-500);
}

.order-card.preparing {
    border-left-color: var(--primary-500);
}

.order-card.ready {
    border-left-color: var(--success-500);
}

.order-card.served {
    border-left-color: var(--success-500);
}

.order-card.completed {
    border-left-color: var(--success-500);
    opacity: 0.8;
}

.order-card.cancelled {
    border-left-color: var(--error-500);
    opacity: 0.6;
}

.order-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--neutral-100);
}

.order-number {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--primary-600);
    margin-bottom: 0.25rem;
}

.order-table {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.order-status-badges {
    display: flex;
    gap: 0.5rem;
}

.order-items {
    margin-bottom: 1rem;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
}

.item-qty {
    font-weight: 700;
    color: var(--primary-600);
    min-width: 2rem;
}

.item-name {
    flex: 1;
    color: var(--neutral-700);
}

.item-price {
    font-weight: 500;
    color: var(--neutral-600);
}

.order-summary {
    padding: 1rem;
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
    margin-bottom: 1rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.25rem 0;
    font-size: 0.875rem;
    color: var(--neutral-600);
}

.summary-item.total {
    font-size: 1rem;
    font-weight: 700;
    color: var(--neutral-900);
    padding-top: 0.5rem;
    margin-top: 0.5rem;
    border-top: 1px solid var(--neutral-200);
}

.order-meta {
    display: flex;
    gap: 1.5rem;
    font-size: 0.8125rem;
    color: var(--neutral-500);
    margin-bottom: 0.75rem;
}

.order-notes {
    padding: 0.75rem;
    background: var(--warning-500);
    background: rgba(234, 179, 8, 0.1);
    border-radius: var(--radius);
    font-size: 0.875rem;
    color: var(--warning-600);
    margin-bottom: 1rem;
}

.order-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--neutral-100);
}

.status-actions {
    display: flex;
    gap: 0.5rem;
}

.payment-actions {
    margin-left: auto;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .header-actions {
        width: 100%;
    }
    
    .header-actions .form-select {
        flex: 1;
    }
    
    .order-header {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .order-status-badges {
        flex-wrap: wrap;
    }
    
    .order-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .status-actions {
        flex-wrap: wrap;
    }
    
    .payment-actions {
        margin-left: 0;
    }
}
</style>
