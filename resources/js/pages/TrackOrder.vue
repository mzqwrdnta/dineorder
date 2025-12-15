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

.track-main {
    padding-top: 2rem;
}

.success-banner {
    text-align: center;
    padding: 2.5rem 1.5rem;
    margin-bottom: 2rem;
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.success-banner h2 {
    font-size: 1.75rem;
    color: var(--neutral-900);
    margin-bottom: 0.5rem;
}

.success-banner p {
    color: var(--neutral-500);
}

.order-card {
    padding: 0;
    overflow: hidden;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
    color: white;
}

.order-number {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.order-table {
    font-size: 0.9375rem;
    opacity: 0.9;
}

.order-time {
    font-size: 0.875rem;
    opacity: 0.9;
}

.order-status-section {
    padding: 1.5rem;
    border-bottom: 1px solid var(--neutral-100);
}

.order-status-section h4,
.order-items-section h4 {
    font-size: 0.875rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--neutral-500);
    margin-bottom: 1.25rem;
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
    width: 2px;
    height: 1rem;
    background: var(--neutral-200);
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
    background: var(--neutral-100);
    border-radius: 50%;
    font-size: 1rem;
}

.status-step.completed .step-icon {
    background: var(--success-500);
}

.status-step.current .step-icon {
    background: var(--primary-500);
    animation: pulse 2s infinite;
}

.step-title {
    font-weight: 600;
    color: var(--neutral-600);
}

.status-step.completed .step-title,
.status-step.current .step-title {
    color: var(--neutral-900);
}

.step-time {
    font-size: 0.75rem;
    color: var(--neutral-400);
}

.order-items-section {
    padding: 1.5rem;
    border-bottom: 1px solid var(--neutral-100);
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
    padding: 0.75rem;
    background: var(--neutral-50);
    border-radius: var(--radius);
}

.item-qty {
    font-weight: 700;
    color: var(--primary-600);
    min-width: 2rem;
}

.item-info {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: var(--neutral-800);
}

.item-notes {
    font-size: 0.8125rem;
    color: var(--neutral-500);
    font-style: italic;
}

.item-price {
    font-weight: 600;
    color: var(--neutral-700);
}

.order-summary-section {
    padding: 1.5rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    color: var(--neutral-600);
}

.summary-row.total {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--neutral-900);
    border-top: 2px solid var(--neutral-200);
    padding-top: 1rem;
    margin-top: 0.5rem;
}

.payment-status {
    padding: 1rem 1.5rem;
    background: var(--neutral-50);
    text-align: center;
}

.track-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: 2rem;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
}
</style>
