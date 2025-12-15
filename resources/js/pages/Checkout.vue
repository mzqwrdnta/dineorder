<template>
    <div class="checkout-page">
        <header class="app-header">
            <div class="header-content">
                <router-link to="/" class="logo">
                    <div class="logo-icon">🍽️</div>
                    <span class="logo-text">DineOrder</span>
                </router-link>
            </div>
        </header>

        <main class="checkout-main">
            <div class="container">
                <h2 class="page-title">Checkout</h2>

                <!-- Customer Info -->
                <div class="checkout-card glass-card">
                    <h3>👤 Informasi Pelanggan</h3>
                    <div class="form-group">
                        <label class="form-label">Nama (opsional)</label>
                        <input 
                            type="text" 
                            v-model="customerName"
                            class="form-input"
                            placeholder="Nama Anda"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP (opsional)</label>
                        <input 
                            type="tel" 
                            v-model="customerPhone"
                            class="form-input"
                            placeholder="08xxxxxxxxxx"
                        >
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="checkout-card glass-card">
                    <h3>📝 Catatan Pesanan</h3>
                    <textarea 
                        v-model="notes"
                        class="form-input form-textarea"
                        placeholder="Catatan tambahan untuk pesanan Anda..."
                        rows="3"
                    ></textarea>
                </div>

                <!-- Order Summary -->
                <div class="checkout-card glass-card">
                    <h3>🛒 Ringkasan Pesanan</h3>
                    <div class="checkout-items">
                        <div 
                            v-for="item in cart.items" 
                            :key="item.id"
                            class="checkout-item"
                        >
                            <span class="item-qty">{{ item.quantity }}x</span>
                            <span class="item-name">{{ item.name }}</span>
                            <span class="item-price">{{ formatPrice(item.price * item.quantity) }}</span>
                        </div>
                    </div>
                    <div class="checkout-totals">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>{{ formatPrice(cart.subtotal) }}</span>
                        </div>
                        <div class="total-row">
                            <span>Pajak (11%)</span>
                            <span>{{ formatPrice(cart.tax) }}</span>
                        </div>
                        <div class="total-row grand-total">
                            <span>Total</span>
                            <span>{{ formatPrice(cart.total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button 
                    class="btn btn-primary btn-lg w-full"
                    @click="submitOrder"
                    :disabled="isSubmitting || cart.isEmpty"
                >
                    {{ isSubmitting ? 'Memproses...' : 'Konfirmasi Pesanan' }}
                </button>
            </div>
        </main>
    </div>
</template>

<script>
import { ref, inject, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { useCartStore } from '../stores/cart';

export default {
    name: 'Checkout',
    props: {
        tableNumber: {
            type: String,
            required: true,
        },
    },
    setup(props) {
        const router = useRouter();
        const cart = useCartStore();
        const showToast = inject('showToast');

        const customerName = ref(cart.customerName);
        const customerPhone = ref(cart.customerPhone);
        const notes = ref(cart.notes);
        const isSubmitting = ref(false);
        const tableId = ref(null);

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const fetchTableInfo = async () => {
            try {
                const response = await axios.get(`/api/public/tables/${props.tableNumber}`);
                if (response.data.success) {
                    tableId.value = response.data.data.id;
                }
            } catch (err) {
                showToast('Meja tidak ditemukan', 'error');
                router.push('/');
            }
        };

        const submitOrder = async () => {
            if (cart.isEmpty) {
                showToast('Keranjang kosong', 'error');
                return;
            }

            cart.setCustomerInfo(customerName.value, customerPhone.value);
            cart.setNotes(notes.value);

            isSubmitting.value = true;
            
            try {
                const order = await cart.submitOrder(tableId.value);
                showToast('Pesanan berhasil dikirim!', 'success');
                router.push(`/track/${order.order_number}`);
            } catch (error) {
                showToast(error.message || 'Gagal mengirim pesanan', 'error');
            } finally {
                isSubmitting.value = false;
            }
        };

        onMounted(() => {
            if (cart.isEmpty) {
                router.push(`/order/${props.tableNumber}`);
                return;
            }
            fetchTableInfo();
        });

        return {
            cart,
            customerName,
            customerPhone,
            notes,
            isSubmitting,
            formatPrice,
            submitOrder,
        };
    },
};
</script>

<style scoped>
.checkout-page {
    min-height: 100vh;
    padding-bottom: 3rem;
}

.checkout-main {
    padding-top: 2rem;
}

.page-title {
    margin-bottom: 1.5rem;
}

.checkout-card {
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.checkout-card h3 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 1.25rem;
    color: var(--neutral-800);
}

.checkout-items {
    margin-bottom: 1rem;
}

.checkout-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--neutral-100);
}

.checkout-item:last-child {
    border-bottom: none;
}

.item-qty {
    font-weight: 700;
    color: var(--primary-600);
    min-width: 2.5rem;
}

.item-name {
    flex: 1;
    color: var(--neutral-700);
}

.item-price {
    font-weight: 600;
    color: var(--neutral-800);
}

.checkout-totals {
    padding-top: 1rem;
    border-top: 2px solid var(--neutral-100);
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    color: var(--neutral-600);
}

.grand-total {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-600);
    padding-top: 0.75rem;
    margin-top: 0.5rem;
    border-top: 2px solid var(--neutral-200);
}
</style>
