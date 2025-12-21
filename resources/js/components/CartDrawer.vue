<template>
    <!-- Overlay -->
    <div 
        class="cart-overlay"
        :class="{ active: cart.isDrawerOpen }"
        @click="cart.closeDrawer()"
    ></div>

    <!-- Drawer -->
    <div class="cart-drawer" :class="{ active: cart.isDrawerOpen }">
        <!-- Handle bar -->
        <div class="cart-handle"></div>
        
        <!-- Header -->
        <div class="cart-drawer-header">
            <h3>🛒 Keranjang</h3>
            <button class="close-btn" @click="cart.closeDrawer()">
                ✕
            </button>
        </div>

        <!-- Body -->
        <div class="cart-drawer-body">
            <!-- Empty State -->
            <div v-if="cart.isEmpty" class="cart-empty">
                <div class="cart-empty-icon">🛒</div>
                <h4 class="cart-empty-title">Keranjang Kosong</h4>
                <p class="cart-empty-text">
                    Tambahkan menu favorit Anda ke keranjang
                </p>
            </div>

            <!-- Cart Items -->
            <div v-else class="cart-items">
                <div 
                    v-for="item in cart.items" 
                    :key="item.id"
                    class="cart-item"
                >
                    <div class="cart-item-image">
                        <img v-if="item.image" :src="item.image" :alt="item.name">
                        <div v-else class="placeholder">🍴</div>
                    </div>
                    <div class="cart-item-info">
                        <h4 class="cart-item-name">{{ item.name }}</h4>
                        <p class="cart-item-price">{{ formatPrice(item.price) }}</p>
                    </div>
                    <div class="cart-item-quantity">
                        <button @click="cart.decrementQuantity(item.id)">−</button>
                        <span>{{ item.quantity }}</span>
                        <button @click="cart.incrementQuantity(item.id)">+</button>
                    </div>
                    <button 
                        class="delete-btn"
                        @click="cart.removeItem(item.id)"
                    >
                        🗑️
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="cart-drawer-footer" v-if="!cart.isEmpty">
            <!-- Summary -->
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>{{ formatPrice(cart.subtotal) }}</span>
                </div>
                <div class="summary-row" v-if="cart.taxEnabled">
                    <span>Pajak ({{ cart.taxRate }}%)</span>
                    <span>{{ formatPrice(cart.tax) }}</span>
                </div>
                <div class="summary-row" v-if="cart.serviceChargeEnabled">
                    <span>Service ({{ cart.serviceChargeRate }}%)</span>
                    <span>{{ formatPrice(cart.serviceCharge) }}</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="total-value">{{ formatPrice(cart.total) }}</span>
                </div>
            </div>

            <!-- Actions -->
            <button 
                class="checkout-btn"
                @click="proceedToCheckout"
                :disabled="isSubmitting"
            >
                <span v-if="!isSubmitting">🛍️ Pesan Sekarang</span>
                <span v-else>Memproses...</span>
            </button>
        </div>
    </div>
</template>

<script>
import { ref, inject } from 'vue';
import { useRouter } from 'vue-router';
import { useCartStore } from '../stores/cart';

export default {
    name: 'CartDrawer',
    props: {
        tableId: {
            type: Number,
            default: null,
        },
    },
    setup(props) {
        const router = useRouter();
        const cart = useCartStore();
        const showToast = inject('showToast');
        const isSubmitting = ref(false);

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const proceedToCheckout = async () => {
            if (!props.tableId) {
                showToast('Informasi meja tidak ditemukan', 'error');
                return;
            }

            isSubmitting.value = true;
            
            try {
                const order = await cart.submitOrder(props.tableId);
                showToast('Pesanan berhasil dikirim!', 'success');
                cart.closeDrawer();
                router.push(`/track/${order.order_number}`);
            } catch (error) {
                showToast(error.message || 'Gagal mengirim pesanan', 'error');
            } finally {
                isSubmitting.value = false;
            }
        };

        return {
            cart,
            isSubmitting,
            formatPrice,
            proceedToCheckout,
        };
    },
};
</script>

<style scoped>
/* Overlay */
.cart-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.cart-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Drawer */
.cart-drawer {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    border-radius: 2rem 2rem 0 0;
    box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
    z-index: 1001;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
    transform: translateY(100%);
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.cart-drawer.active {
    transform: translateY(0);
}

/* Handle bar */
.cart-handle {
    width: 40px;
    height: 4px;
    background: #e0e0e0;
    border-radius: 2px;
    margin: 12px auto 0;
}

/* Header */
.cart-drawer-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #f0f0f0;
}

.cart-drawer-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.close-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: #f5f5f5;
    color: #666;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-btn:hover {
    background: #e0e0e0;
    color: #333;
}

/* Body */
.cart-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 1.5rem;
    min-height: 150px;
}

/* Empty state */
.cart-empty {
    text-align: center;
    padding: 3rem 1rem;
}

.cart-empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.cart-empty-title {
    font-weight: 600;
    color: #666;
    margin-bottom: 0.5rem;
    font-size: 1.125rem;
}

.cart-empty-text {
    font-size: 0.875rem;
    color: #999;
    margin: 0;
}

/* Cart items */
.cart-items {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f9f9f9;
    border-radius: 1rem;
    transition: all 0.2s ease;
}

.cart-item:hover {
    background: #ecfdf5;
}

.cart-item-image {
    width: 60px;
    height: 60px;
    border-radius: 0.75rem;
    overflow: hidden;
    flex-shrink: 0;
    background: white;
}

.cart-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cart-item-image .placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    font-size: 1.5rem;
}

.cart-item-info {
    flex: 1;
    min-width: 0;
}

.cart-item-name {
    font-weight: 600;
    color: #1a1a1a;
    margin: 0 0 0.25rem 0;
    font-size: 0.9375rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.cart-item-price {
    font-size: 0.875rem;
    color: #10b981;
    font-weight: 600;
    margin: 0;
}

/* Quantity controls */
.cart-item-quantity {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: white;
    border-radius: 9999px;
    padding: 0.25rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.cart-item-quantity button {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    background: #f5f5f5;
    color: #666;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-item-quantity button:hover {
    background: #10b981;
    color: white;
}

.cart-item-quantity span {
    min-width: 24px;
    text-align: center;
    font-weight: 600;
    color: #1a1a1a;
}

.delete-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #ef4444;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.delete-btn:hover {
    background: rgba(239, 68, 68, 0.1);
}

/* Footer - Memphis Style */
.cart-drawer-footer {
    padding: 1rem 1.5rem 1.5rem;
    border-top: 3px solid #1a1a1a;
    background: var(--bg-yellow);
}

/* Summary */
.cart-summary {
    margin-bottom: 1rem;
    background: white;
    border-radius: 1rem;
    border: 2px solid #1a1a1a;
    padding: 1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    font-size: 0.9375rem;
    font-weight: 600;
    color: #525252;
}

.summary-row.total {
    border-top: 2px dashed #e5e5e5;
    margin-top: 0.5rem;
    padding-top: 0.75rem;
    font-weight: 900;
    color: #1a1a1a;
}

.total-value {
    font-size: 1.25rem;
    color: #1a1a1a;
}

/* Checkout button - Memphis */
.checkout-btn {
    width: 100%;
    padding: 1rem 1.5rem;
    border: 3px solid #1a1a1a;
    border-radius: 1rem;
    background: var(--bg-coral);
    color: white;
    font-size: 1rem;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 4px 4px 0 0 #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.checkout-btn:hover:not(:disabled) {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.checkout-btn:active:not(:disabled) {
    transform: translate(1px, 1px);
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

.checkout-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Mobile responsiveness */
@media (max-width: 480px) {
    .cart-drawer {
        border-radius: 1.5rem 1.5rem 0 0;
    }
    
    .cart-drawer-header,
    .cart-drawer-body,
    .cart-drawer-footer {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .cart-item {
        padding: 0.75rem;
    }
    
    .cart-item-image {
        width: 50px;
        height: 50px;
    }
}
</style>

