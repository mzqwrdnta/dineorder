<template>
    <div class="modal-overlay active" @click.self="$emit('close')">
        <div class="modal item-modal">
            <!-- Image Section -->
            <div class="modal-image">
                <img 
                    v-if="item.image_url" 
                    :src="item.image_url" 
                    :alt="item.name"
                >
                <div v-else class="placeholder">
                    {{ item.category?.icon || '🍴' }}
                </div>
                <button class="close-btn" @click="$emit('close')">✕</button>
                
                <!-- Badges -->
                <div class="item-badges">
                    <span class="badge badge-primary" v-if="item.is_featured">⭐ Andalan</span>
                    <span class="badge badge-warning" v-if="item.is_popular">🔥 Populer</span>
                </div>
            </div>

            <!-- Content -->
            <div class="modal-body">
                <div class="item-category" v-if="item.category">
                    {{ item.category.icon }} {{ item.category.name }}
                </div>
                
                <h2 class="item-title">{{ item.name }}</h2>
                
                <p class="item-description" v-if="item.description">
                    {{ item.description }}
                </p>

                <!-- Price -->
                <div class="item-price-section">
                    <div class="price-display">
                        <span class="current-price">{{ formatPrice(item.final_price) }}</span>
                        <span class="original-price" v-if="item.has_discount">
                            {{ formatPrice(item.price) }}
                        </span>
                        <span class="discount-badge" v-if="item.has_discount">
                            -{{ discountPercent }}%
                        </span>
                    </div>
                    <div class="prep-time" v-if="item.preparation_time">
                        ⏱️ {{ item.preparation_time }} menit
                    </div>
                </div>

                <!-- Quantity Selector -->
                <div class="quantity-section">
                    <label>Jumlah</label>
                    <div class="quantity-selector">
                        <button @click="decrementQty">−</button>
                        <span>{{ quantity }}</span>
                        <button @click="incrementQty">+</button>
                    </div>
                </div>

                <!-- Notes -->
                <div class="notes-section">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea 
                        v-model="notes"
                        class="form-input form-textarea"
                        placeholder="Contoh: tidak pedas, tanpa bawang..."
                        rows="2"
                    ></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button class="btn btn-outline" @click="$emit('close')">
                    Batal
                </button>
                <button 
                    class="btn btn-primary btn-lg"
                    @click="addToCart"
                >
                    Tambahkan {{ formatPrice(item.final_price * quantity) }}
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed } from 'vue';

export default {
    name: 'ItemModal',
    props: {
        item: {
            type: Object,
            required: true,
        },
    },
    emits: ['close', 'add-to-cart'],
    setup(props, { emit }) {
        const quantity = ref(1);
        const notes = ref('');

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const discountPercent = computed(() => {
            if (props.item.has_discount) {
                const discount = ((props.item.price - props.item.final_price) / props.item.price) * 100;
                return Math.round(discount);
            }
            return 0;
        });

        const incrementQty = () => {
            quantity.value++;
        };

        const decrementQty = () => {
            if (quantity.value > 1) {
                quantity.value--;
            }
        };

        const addToCart = () => {
            emit('add-to-cart', props.item, quantity.value, notes.value);
        };

        return {
            quantity,
            notes,
            formatPrice,
            discountPercent,
            incrementQty,
            decrementQty,
            addToCart,
        };
    },
};
</script>

<style scoped>
/* Modal overlay - from global but override for this specific modal */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 1rem;
}

.item-modal {
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 8px 8px 0 0 #1a1a1a;
    max-width: 450px;
    width: 100%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Image Section - Memphis */
.modal-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    border-bottom: 3px solid #1a1a1a;
}

.modal-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.modal-image .placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--bg-yellow), var(--bg-coral), var(--bg-cyan));
    font-size: 5rem;
}

.close-btn {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 3px solid #1a1a1a;
    border-radius: 50%;
    font-size: 1.25rem;
    font-weight: 900;
    cursor: pointer;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    transition: all 0.15s ease;
}

.close-btn:hover {
    background: var(--bg-coral);
    color: white;
    transform: translate(-2px, -2px);
    box-shadow: 5px 5px 0 0 #1a1a1a;
}

.item-badges {
    position: absolute;
    bottom: 0.75rem;
    left: 0.75rem;
    display: flex;
    gap: 0.5rem;
}

.item-badges .badge {
    padding: 0.375rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 800;
    border-radius: 2rem;
    border: 2px solid #1a1a1a;
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

.badge-primary {
    background: var(--bg-yellow);
    color: #1a1a1a;
}

.badge-warning {
    background: var(--bg-coral);
    color: white;
}

/* Body Section */
.modal-body {
    padding: 1.25rem 1.5rem;
    overflow-y: auto;
    flex: 1;
}

.item-category {
    font-size: 0.875rem;
    font-weight: 700;
    color: #525252;
    margin-bottom: 0.5rem;
}

.item-title {
    font-size: 1.375rem;
    font-weight: 900;
    color: #1a1a1a;
    margin-bottom: 0.75rem;
}

.item-description {
    color: #525252;
    font-weight: 500;
    line-height: 1.6;
    margin-bottom: 1rem;
}

/* Price Section - Memphis */
.item-price-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
    padding: 1rem;
    background: var(--bg-yellow);
    border-radius: 1rem;
    border: 2px solid #1a1a1a;
}

.price-display {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.current-price {
    font-size: 1.375rem;
    font-weight: 900;
    color: #1a1a1a;
}

.original-price {
    font-size: 1rem;
    color: #737373;
    text-decoration: line-through;
}

.discount-badge {
    background: var(--bg-coral);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 0.5rem;
    border: 2px solid #1a1a1a;
    font-size: 0.75rem;
    font-weight: 800;
}

.prep-time {
    font-size: 0.875rem;
    font-weight: 600;
    color: #525252;
}

/* Quantity Section - Memphis */
.quantity-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
}

.quantity-section label {
    font-weight: 800;
    color: #1a1a1a;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    background: white;
    border: 3px solid #1a1a1a;
    border-radius: 2rem;
    padding: 0.25rem;
}

.quantity-selector button {
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 50%;
    background: var(--bg-yellow);
    font-size: 1.25rem;
    font-weight: 900;
    cursor: pointer;
    transition: all 0.15s ease;
}

.quantity-selector button:hover {
    background: var(--bg-coral);
    color: white;
}

.quantity-selector span {
    min-width: 40px;
    text-align: center;
    font-size: 1.25rem;
    font-weight: 900;
    color: #1a1a1a;
}

.notes-section {
    margin-bottom: 0.5rem;
}

/* Footer - Memphis */
.modal-footer {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    border-top: 3px dashed #e5e5e5;
    background: var(--bg-cyan);
}

.modal-footer .btn {
    flex: 1;
}

.modal-footer .btn-lg {
    flex: 2;
}

/* Responsive */
@media (max-width: 480px) {
    .modal-image {
        height: 160px;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .item-title {
        font-size: 1.25rem;
    }
}
</style>
