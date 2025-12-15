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
.item-modal {
    max-width: 450px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
}

.modal-image {
    position: relative;
    height: 220px;
    overflow: hidden;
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
    background: linear-gradient(135deg, var(--primary-100), var(--secondary-100));
    font-size: 5rem;
}

.close-btn {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: none;
    border-radius: var(--radius-full);
    font-size: 1.125rem;
    cursor: pointer;
    box-shadow: var(--shadow-md);
    transition: all var(--transition-fast);
}

.close-btn:hover {
    background: var(--neutral-100);
    transform: scale(1.1);
}

.item-badges {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    display: flex;
    gap: 0.5rem;
}

.item-category {
    font-size: 0.875rem;
    color: var(--neutral-500);
    margin-bottom: 0.5rem;
}

.item-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--neutral-900);
    margin-bottom: 0.75rem;
}

.item-description {
    color: var(--neutral-600);
    line-height: 1.6;
    margin-bottom: 1.25rem;
}

.item-price-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: var(--neutral-50);
    border-radius: var(--radius-lg);
}

.price-display {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.current-price {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--primary-600);
}

.original-price {
    font-size: 1rem;
    color: var(--neutral-400);
    text-decoration: line-through;
}

.discount-badge {
    background: var(--error-500);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: var(--radius);
    font-size: 0.75rem;
    font-weight: 700;
}

.prep-time {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.quantity-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
}

.quantity-section label {
    font-weight: 600;
    color: var(--neutral-700);
}

.notes-section {
    margin-bottom: 1rem;
}

.modal-footer {
    gap: 1rem;
}

.modal-footer .btn-lg {
    flex: 1;
}
</style>
