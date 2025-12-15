<template>
    <!-- Overlay -->
    <div 
        class="cart-drawer-overlay"
        :class="{ active: cart.isDrawerOpen }"
        @click="cart.closeDrawer()"
    ></div>

    <!-- Drawer -->
    <div class="cart-drawer" :class="{ active: cart.isDrawerOpen }">
        <!-- Header -->
        <div class="cart-drawer-header">
            <h3>🛒 Keranjang</h3>
            <button class="btn btn-icon btn-ghost btn-sm" @click="cart.closeDrawer()">
                ✕
            </button>
        </div>

        <!-- Body -->
        <div class="cart-drawer-body">
            <!-- Empty State -->
            <div v-if="cart.isEmpty" class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <h3 class="empty-state-title">Keranjang Kosong</h3>
                <p class="empty-state-description">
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
                    <div class="cart-item-details">
                        <h4 class="cart-item-name">{{ item.name }}</h4>
                        <p class="cart-item-price">{{ formatPrice(item.price) }}</p>
                        <div class="cart-item-quantity">
                            <button @click="cart.decrementQuantity(item.id)">−</button>
                            <span>{{ item.quantity }}</span>
                            <button @click="cart.incrementQuantity(item.id)">+</button>
                        </div>
                    </div>
                    <button 
                        class="btn btn-icon btn-ghost btn-sm delete-btn"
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
                <div class="cart-summary-row">
                    <span>Subtotal</span>
                    <span>{{ formatPrice(cart.subtotal) }}</span>
                </div>
                <div class="cart-summary-row">
                    <span>Pajak (11%)</span>
                    <span>{{ formatPrice(cart.tax) }}</span>
                </div>
                <div class="cart-summary-row total">
                    <span>Total</span>
                    <span>{{ formatPrice(cart.total) }}</span>
                </div>
            </div>

            <!-- Actions -->
            <button 
                class="btn btn-primary w-full btn-lg"
                @click="proceedToCheckout"
                :disabled="isSubmitting"
            >
                <span v-if="!isSubmitting">Pesan Sekarang</span>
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
.cart-item .placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--neutral-100);
    font-size: 1.5rem;
}

.delete-btn {
    flex-shrink: 0;
    color: var(--error-500);
}

.delete-btn:hover {
    background: rgba(239, 68, 68, 0.1);
}
</style>
