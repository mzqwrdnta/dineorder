<template>
    <div class="admin-page">
        <div class="page-header">
            <div class="header-info">
                <div class="header-icon">🔔</div>
                <div>
                    <h1>Pesanan</h1>
                    <p class="page-subtitle">Kelola semua pesanan pelanggan</p>
                </div>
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
                :class="'status-' + order.status"
            >
                <div class="order-header">
                    <div class="order-main-info">
                        <h3 class="order-number">{{ order.order_number }}</h3>
                        <div class="order-table-badge">
                            <span class="table-emoji">🪑</span>
                            Meja {{ order.table?.table_number }}
                        </div>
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
                        <div class="item-qty-badge">{{ item.quantity }}x</div>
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
                    <span class="meta-item">
                        <span class="meta-icon">🕐</span>
                        {{ formatDateTime(order.created_at) }}
                    </span>
                    <span v-if="order.customer_name" class="meta-item">
                        <span class="meta-icon">👤</span>
                        {{ order.customer_name }}
                    </span>
                </div>

                <div class="order-notes" v-if="order.notes">
                    <span class="notes-icon">📝</span>
                    <span><strong>Catatan:</strong> {{ order.notes }}</span>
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
                            class="btn btn-sm btn-accent"
                            @click="updateOrderStatus(order, 'preparing')"
                        >
                            👨‍🍳 Mulai Masak
                        </button>
                        <button 
                            v-if="order.status === 'preparing'"
                            class="btn btn-sm btn-secondary"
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
                            class="btn btn-sm btn-outline btn-danger"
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
                preparing: 'badge-accent',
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
    margin-bottom: 2rem;
    background: white;
    padding: 1.5rem;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
}

.header-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--accent-100) 0%, var(--accent-200) 100%);
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.page-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: var(--neutral-800);
}

.page-subtitle {
    color: var(--neutral-500);
    font-size: 0.9375rem;
}

.header-actions {
    display: flex;
    gap: 0.75rem;
}

.header-actions .form-select {
    width: 200px;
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
    border-radius: var(--radius-2xl);
    padding: 1.75rem;
    box-shadow: var(--shadow-card);
    border-left: 5px solid var(--neutral-300);
    transition: all var(--transition-normal);
    position: relative;
    overflow: hidden;
}

.order-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: 0.05;
    transform: translate(30%, -30%);
}

.order-card:hover {
    box-shadow: var(--shadow-xl);
    transform: translateY(-2px);
}

.order-card.status-pending {
    border-left-color: var(--warning-500);
}
.order-card.status-pending::before {
    background: var(--warning-500);
}

.order-card.status-confirmed {
    border-left-color: var(--info-500);
}
.order-card.status-confirmed::before {
    background: var(--info-500);
}

.order-card.status-preparing {
    border-left-color: var(--accent-500);
}
.order-card.status-preparing::before {
    background: var(--accent-500);
}

.order-card.status-ready {
    border-left-color: var(--primary-500);
}
.order-card.status-ready::before {
    background: var(--primary-500);
}

.order-card.status-served {
    border-left-color: var(--success-500);
}
.order-card.status-served::before {
    background: var(--success-500);
}

.order-card.status-completed {
    border-left-color: var(--success-600);
    opacity: 0.85;
}

.order-card.status-cancelled {
    border-left-color: var(--error-500);
    opacity: 0.65;
}

.order-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1.25rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid var(--neutral-100);
}

.order-number {
    font-size: 1.25rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary-600) 0%, var(--secondary-500) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.order-table-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, var(--neutral-100) 0%, var(--neutral-50) 100%);
    border-radius: var(--radius-lg);
    font-size: 0.875rem;
    color: var(--neutral-600);
    font-weight: 500;
}

.table-emoji {
    font-size: 1rem;
}

.order-status-badges {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.order-items {
    margin-bottom: 1.25rem;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.625rem 0;
    border-bottom: 1px dashed var(--neutral-100);
}

.order-item:last-child {
    border-bottom: none;
}

.item-qty-badge {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, var(--primary-100) 0%, var(--primary-200) 100%);
    color: var(--primary-700);
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.875rem;
}

.item-name {
    flex: 1;
    color: var(--neutral-700);
    font-weight: 500;
}

.item-price {
    font-weight: 600;
    color: var(--neutral-600);
}

.order-summary {
    padding: 1.25rem;
    background: linear-gradient(135deg, var(--neutral-50) 0%, white 100%);
    border-radius: var(--radius-xl);
    margin-bottom: 1.25rem;
    border: 1px solid var(--neutral-100);
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.375rem 0;
    font-size: 0.9375rem;
    color: var(--neutral-600);
}

.summary-item.total {
    font-size: 1.125rem;
    font-weight: 800;
    color: var(--neutral-800);
    padding-top: 0.75rem;
    margin-top: 0.75rem;
    border-top: 2px dashed var(--neutral-200);
}

.order-meta {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.meta-icon {
    font-size: 1rem;
}

.order-notes {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    background: linear-gradient(135deg, var(--tertiary-50) 0%, var(--tertiary-100) 100%);
    border-radius: var(--radius-xl);
    font-size: 0.9375rem;
    color: var(--warning-700);
    margin-bottom: 1.25rem;
    border: 1px solid var(--tertiary-200);
}

.notes-icon {
    font-size: 1.125rem;
}

.order-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-top: 1.25rem;
    border-top: 1px solid var(--neutral-100);
}

.status-actions {
    display: flex;
    gap: 0.625rem;
    flex-wrap: wrap;
}

.btn-danger {
    background: linear-gradient(135deg, var(--error-50) 0%, var(--pink-50) 100%);
    color: var(--error-600);
    border: 1px solid var(--error-200);
}

.btn-danger:hover {
    background: linear-gradient(135deg, var(--error-100) 0%, var(--pink-100) 100%);
}

.payment-actions {
    margin-left: auto;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1.25rem;
}

.empty-state-title {
    font-size: 1.375rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 0.5rem;
}

.empty-state-description {
    color: var(--neutral-500);
    font-size: 1rem;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.25rem;
    }
    
    .header-actions {
        width: 100%;
    }
    
    .header-actions .form-select {
        flex: 1;
    }
    
    .order-header {
        flex-direction: column;
        gap: 1rem;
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
