<template>
    <div class="track-page">
        <!-- Header -->
        <header class="app-header">
            <div class="header-content">
                <router-link to="/" class="logo">
                    <div class="logo-icon">🍽️</div>
                    <span class="logo-text">DineOrder</span>
                </router-link>
            </div>
        </header>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
            <p>Memuat pesanan...</p>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="error-container">
            <div class="empty-state">
                <div class="empty-state-icon">😕</div>
                <h3 class="empty-state-title">{{ error }}</h3>
                <router-link to="/" class="btn btn-primary">Kembali ke Beranda</router-link>
            </div>
        </div>

        <!-- Order Details -->
        <main v-else-if="order" class="track-main">
            <div class="container">
                <!-- Success Banner -->
                <div class="success-banner animate-scale-in">
                    <div class="success-icon">✅</div>
                    <h2>Pesanan Diterima!</h2>
                    <p>Terima kasih, pesanan Anda sedang diproses</p>
                </div>

                <!-- Order Info Card -->
                <div class="order-card glass-card">
                    <div class="order-header">
                        <div>
                            <div class="order-number">{{ order.order_number }}</div>
                            <div class="order-table">
                                🪑 Meja {{ order.table?.table_number }}
                            </div>
                        </div>
                        <div class="order-time">
                            {{ formatTime(order.created_at) }}
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="order-status-section">
                        <h4>Status Pesanan</h4>
                        <div class="status-tracker">
                            <div 
                                v-for="(step, index) in statusSteps" 
                                :key="step.key"
                                class="status-step"
                                :class="{ 
                                    completed: isStepCompleted(step.key),
                                    current: isCurrentStep(step.key)
                                }"
                            >
                                <div class="step-line" v-if="index > 0"></div>
                                <div class="step-content">
                                    <div class="step-icon">{{ step.icon }}</div>
                                    <div class="step-info">
                                        <div class="step-title">{{ step.label }}</div>
                                        <div class="step-time" v-if="getStepTime(step.key)">
                                            {{ formatTime(getStepTime(step.key)) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="order-items-section">
                        <h4>Detail Pesanan</h4>
                        <div class="order-items">
                            <div 
                                v-for="item in order.items" 
                                :key="item.id"
                                class="order-item"
                            >
                                <div class="item-qty">{{ item.quantity }}x</div>
                                <div class="item-info">
                                    <div class="item-name">{{ item.menu_item_name }}</div>
                                    <div class="item-notes" v-if="item.notes">{{ item.notes }}</div>
                                </div>
                                <div class="item-price">{{ formatPrice(item.subtotal) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="order-summary-section">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>{{ formatPrice(order.subtotal) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Pajak</span>
                            <span>{{ formatPrice(order.tax) }}</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>{{ formatPrice(order.total) }}</span>
                        </div>
                    </div>

                    <!-- Payment Status -->
                    <div class="payment-status">
                        <span class="badge" :class="paymentBadgeClass">
                            {{ order.payment_status === 'paid' ? '✓ Sudah Dibayar' : '⏳ Belum Dibayar' }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="track-actions">
                    <router-link 
                        v-if="order.table" 
                        :to="`/order/${order.table.table_number}`" 
                        class="btn btn-primary btn-lg"
                    >
                        Pesan Lagi
                    </router-link>
                    <router-link to="/" class="btn btn-outline btn-lg">
                        Kembali ke Beranda
                    </router-link>
                </div>
            </div>
        </main>
    </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

export default {
    name: 'TrackOrder',
    props: {
        orderNumber: {
            type: String,
            required: true,
        },
    },
    setup(props) {
        const order = ref(null);
        const isLoading = ref(true);
        const error = ref(null);
        let pollInterval = null;

        const statusSteps = [
            { key: 'pending', icon: '📝', label: 'Pesanan Diterima' },
            { key: 'confirmed', icon: '✅', label: 'Dikonfirmasi' },
            { key: 'preparing', icon: '👨‍🍳', label: 'Sedang Dimasak' },
            { key: 'ready', icon: '🔔', label: 'Siap Disajikan' },
            { key: 'served', icon: '🍽️', label: 'Sudah Disajikan' },
        ];

        const statusOrder = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'completed'];

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const formatTime = (dateString) => {
            const date = new Date(dateString);
            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
            });
        };

        const isStepCompleted = (stepKey) => {
            if (!order.value) return false;
            const currentIndex = statusOrder.indexOf(order.value.status);
            const stepIndex = statusOrder.indexOf(stepKey);
            return stepIndex < currentIndex;
        };

        const isCurrentStep = (stepKey) => {
            return order.value?.status === stepKey;
        };

        const getStepTime = (stepKey) => {
            if (!order.value) return null;
            switch (stepKey) {
                case 'pending': return order.value.created_at;
                case 'confirmed': return order.value.confirmed_at;
                case 'preparing': return order.value.prepared_at;
                case 'served': return order.value.served_at;
                default: return null;
            }
        };

        const paymentBadgeClass = computed(() => {
            return order.value?.payment_status === 'paid' ? 'badge-success' : 'badge-warning';
        });

        const fetchOrder = async () => {
            try {
                const response = await axios.get(`/api/public/orders/${props.orderNumber}/track`);
                if (response.data.success) {
                    order.value = response.data.data;
                }
            } catch (err) {
                error.value = 'Pesanan tidak ditemukan';
            } finally {
                isLoading.value = false;
            }
        };

        onMounted(() => {
            fetchOrder();
            // Poll for updates every 10 seconds
            pollInterval = setInterval(fetchOrder, 10000);
        });

        onUnmounted(() => {
            if (pollInterval) {
                clearInterval(pollInterval);
            }
        });

        return {
            order,
            isLoading,
            error,
            statusSteps,
            formatPrice,
            formatTime,
            isStepCompleted,
            isCurrentStep,
            getStepTime,
            paymentBadgeClass,
        };
    },
};
</script>

<style scoped>
.track-page {
    min-height: 100vh;
    padding-bottom: 3rem;
    background: var(--bg-yellow);
}

/* Header - Memphis Style */
.app-header {
    background: white;
    border-bottom: 3px solid #1a1a1a;
}

.header-content {
    display: flex;
    align-items: center;
    padding: 1rem 1.25rem;
    max-width: 1200px;
    margin: 0 auto;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    text-decoration: none;
}

.logo-icon {
    width: 44px;
    height: 44px;
    background: var(--bg-yellow);
    border-radius: 0.75rem;
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.375rem;
}

.logo-text {
    font-size: 1.375rem;
    font-weight: 900;
    color: #1a1a1a;
}

.loading-container,
.error-container {
    min-height: 60vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #1a1a1a;
    border-top-color: var(--bg-coral);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.container {
    max-width: 600px;
    margin: 0 auto;
    padding: 0 1rem;
}

.track-main {
    padding-top: 1.5rem;
}

/* Success Banner - Memphis */
.success-banner {
    text-align: center;
    padding: 2rem 1.5rem;
    margin-bottom: 1.5rem;
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 5px 5px 0 0 #1a1a1a;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: var(--success-500);
    border-radius: 50%;
    border: 3px solid #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin: 0 auto 1rem;
}

.success-banner h2 {
    font-size: 1.5rem;
    font-weight: 900;
    color: #1a1a1a;
    margin-bottom: 0.5rem;
}

.success-banner p {
    color: #525252;
    font-weight: 600;
}

/* Order Card - Memphis */
.order-card {
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 5px 5px 0 0 #1a1a1a;
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1.25rem 1.5rem;
    background: var(--bg-cyan);
    border-bottom: 3px solid #1a1a1a;
    color: #1a1a1a;
}

.order-number {
    font-size: 1.25rem;
    font-weight: 900;
    margin-bottom: 0.25rem;
}

.order-table {
    font-size: 0.9375rem;
    font-weight: 700;
}

.order-time {
    font-size: 0.875rem;
    font-weight: 700;
    background: white;
    padding: 0.375rem 0.75rem;
    border-radius: 2rem;
    border: 2px solid #1a1a1a;
}

/* Status Section */
.order-status-section {
    padding: 1.25rem 1.5rem;
    border-bottom: 3px dashed #e5e5e5;
}

.order-status-section h4,
.order-items-section h4 {
    font-size: 0.875rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #525252;
    margin-bottom: 1rem;
}

.status-tracker {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.status-step {
    position: relative;
    padding-left: 3rem;
}

.step-line {
    position: absolute;
    left: 0.9375rem;
    top: -1rem;
    width: 3px;
    height: 1rem;
    background: #e5e5e5;
}

.status-step.completed .step-line {
    background: var(--success-500);
}

.step-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 0;
}

.step-icon {
    position: absolute;
    left: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    border: 2px solid #d4d4d4;
    border-radius: 50%;
    font-size: 1rem;
}

.status-step.completed .step-icon {
    background: var(--success-500);
    border-color: #1a1a1a;
}

.status-step.current .step-icon {
    background: var(--bg-yellow);
    border: 2px solid #1a1a1a;
    box-shadow: 2px 2px 0 0 #1a1a1a;
    animation: pulse 2s infinite;
}

.step-title {
    font-weight: 700;
    color: #737373;
}

.status-step.completed .step-title,
.status-step.current .step-title {
    color: #1a1a1a;
    font-weight: 800;
}

.step-time {
    font-size: 0.75rem;
    font-weight: 600;
    color: #a3a3a3;
}

/* Items Section */
.order-items-section {
    padding: 1.25rem 1.5rem;
    border-bottom: 3px dashed #e5e5e5;
}

.order-items {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.order-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 0.875rem;
    background: var(--bg-yellow);
    border-radius: 0.75rem;
    border: 2px solid #1a1a1a;
}

.item-qty {
    font-weight: 900;
    color: #1a1a1a;
    min-width: 2rem;
}

.item-info {
    flex: 1;
}

.item-name {
    font-weight: 700;
    color: #1a1a1a;
}

.item-notes {
    font-size: 0.8125rem;
    color: #525252;
    font-style: italic;
}

.item-price {
    font-weight: 800;
    color: #1a1a1a;
}

/* Summary Section */
.order-summary-section {
    padding: 1.25rem 1.5rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    font-weight: 600;
    color: #525252;
}

.summary-row.total {
    font-size: 1.125rem;
    font-weight: 900;
    color: #1a1a1a;
    border-top: 3px dashed #e5e5e5;
    padding-top: 1rem;
    margin-top: 0.5rem;
}

/* Payment Status */
.payment-status {
    padding: 1rem 1.5rem;
    background: #f5f5f5;
    text-align: center;
}

.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    font-weight: 800;
    border-radius: 2rem;
    border: 2px solid #1a1a1a;
}

.badge-success {
    background: var(--success-500);
    color: white;
}

.badge-warning {
    background: var(--bg-yellow);
    color: #1a1a1a;
}

/* Actions - Memphis */
.track-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: 1.5rem;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 800;
    border-radius: 1rem;
    border: 3px solid #1a1a1a;
    text-decoration: none;
    transition: all 0.15s ease;
    cursor: pointer;
}

.btn-primary {
    background: var(--bg-coral);
    color: white;
    box-shadow: 4px 4px 0 0 #1a1a1a;
}

.btn-primary:hover {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.btn-outline {
    background: white;
    color: #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
}

.btn-outline:hover {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
    background: var(--bg-yellow);
}

.btn-lg {
    padding: 1rem 2rem;
}

/* Empty state */
.empty-state {
    text-align: center;
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 5px 5px 0 0 #1a1a1a;
    padding: 2rem;
}

.empty-state-icon {
    font-size: 3.5rem;
    margin-bottom: 1rem;
}

.empty-state-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 1rem;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}

/* Mobile Responsive */
@media (max-width: 480px) {
    .success-banner {
        padding: 1.5rem 1rem;
    }
    
    .success-icon {
        width: 64px;
        height: 64px;
        font-size: 2rem;
    }
    
    .success-banner h2 {
        font-size: 1.25rem;
    }
    
    .order-header {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .order-time {
        align-self: flex-start;
    }
}
</style>
