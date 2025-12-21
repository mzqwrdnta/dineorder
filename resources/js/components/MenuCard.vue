<template>
    <div class="menu-card" @click="$emit('click')">
        <!-- Image -->
        <div class="menu-card-image">
            <img 
                v-if="item.image_url" 
                :src="item.image_url" 
                :alt="item.name"
                loading="lazy"
            >
            <div v-else class="placeholder">
                {{ getCategoryIcon }}
            </div>

            <!-- Badges -->
            <div class="menu-card-badge" v-if="item.is_featured || item.is_popular">
                <span class="badge badge-primary" v-if="item.is_featured">⭐ Andalan</span>
                <span class="badge badge-warning" v-else-if="item.is_popular">🔥 Populer</span>
            </div>

            <!-- Discount Badge -->
            <div class="menu-card-discount" v-if="item.has_discount">
                {{ discountPercent }}% OFF
            </div>
        </div>

        <!-- Content -->
        <div class="menu-card-content">
            <h4 class="menu-card-title">{{ item.name }}</h4>
            <p class="menu-card-description" v-if="item.description">
                {{ item.description }}
            </p>
            
            <div class="menu-card-footer">
                <div class="menu-card-price">
                    <span class="current">{{ formatPrice(item.final_price) }}</span>
                    <span class="original" v-if="item.has_discount">
                        {{ formatPrice(item.price) }}
                    </span>
                </div>
                <button 
                    class="btn btn-primary btn-sm btn-icon"
                    @click.stop="$emit('add-to-cart', item)"
                >
                    +
                </button>
            </div>

            <!-- Preparation Time -->
            <div class="menu-card-meta" v-if="item.preparation_time">
                <span>⏱️ {{ item.preparation_time }} menit</span>
            </div>
        </div>
    </div>
</template>

<script>
import { computed } from 'vue';

export default {
    name: 'MenuCard',
    props: {
        item: {
            type: Object,
            required: true,
        },
    },
    emits: ['click', 'add-to-cart'],
    setup(props) {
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

        const getCategoryIcon = computed(() => {
            const category = props.item.category;
            return category?.icon || '🍴';
        });

        return {
            formatPrice,
            discountPercent,
            getCategoryIcon,
        };
    },
};
</script>

<style scoped>
.menu-card {
    background: white;
    border-radius: 1.25rem;
    overflow: hidden;
    border: 3px solid #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
    transition: all 0.2s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.menu-card:hover {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.menu-card:active {
    transform: translate(1px, 1px);
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

/* Image Section */
.menu-card-image {
    position: relative;
    height: 140px;
    overflow: hidden;
    background: linear-gradient(135deg, #FFD93D 0%, #FF6B6B 50%, #4ECDC4 100%);
    border-bottom: 3px solid #1a1a1a;
}

.menu-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.menu-card:hover .menu-card-image img {
    transform: scale(1.05);
}

.menu-card-image .placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    background: linear-gradient(135deg, #FFD93D 0%, #FFEB99 100%);
}

/* Badge */
.menu-card-badge {
    position: absolute;
    top: 0.625rem;
    left: 0.625rem;
    z-index: 5;
}

.menu-card-badge .badge {
    display: inline-flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    font-size: 0.6875rem;
    font-weight: 800;
    border-radius: 2rem;
    border: 2px solid #1a1a1a;
    box-shadow: 2px 2px 0 0 #1a1a1a;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}

.menu-card-badge .badge-primary {
    background: #FFD93D;
    color: #1a1a1a;
}

.menu-card-badge .badge-warning {
    background: #FF6B6B;
    color: white;
}

/* Discount Badge */
.menu-card-discount {
    position: absolute;
    top: 0.625rem;
    right: 0.625rem;
    background: #FF6B6B;
    color: white;
    padding: 0.25rem 0.625rem;
    font-size: 0.6875rem;
    font-weight: 800;
    border-radius: 1rem;
    border: 2px solid #1a1a1a;
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

/* Content Section */
.menu-card-content {
    padding: 1rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    background: white;
}

.menu-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 0.375rem;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.menu-card-description {
    font-size: 0.8125rem;
    color: #525252;
    line-height: 1.5;
    margin-bottom: 0.75rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

/* Footer */
.menu-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding-top: 0.75rem;
    border-top: 2px dashed #e5e5e5;
}

.menu-card-price {
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
}

.menu-card-price .current {
    font-size: 1.0625rem;
    font-weight: 900;
    color: #1a1a1a;
    letter-spacing: -0.02em;
}

.menu-card-price .original {
    font-size: 0.75rem;
    color: #a3a3a3;
    text-decoration: line-through;
}

/* Add to Cart Button - Coral with Memphis style */
.menu-card-footer .btn {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 800;
    background: #FF6B6B;
    color: white;
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    transition: all 0.15s ease;
    flex-shrink: 0;
}

.menu-card-footer .btn:hover {
    transform: translate(-1px, -1px);
    box-shadow: 4px 4px 0 0 #1a1a1a;
    background: #ff4757;
}

.menu-card-footer .btn:active {
    transform: translate(1px, 1px);
    box-shadow: 1px 1px 0 0 #1a1a1a;
}

/* Meta Info */
.menu-card-meta {
    margin-top: 0.625rem;
    padding-top: 0.5rem;
    font-size: 0.75rem;
    color: #737373;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

/* Not Available State */
.menu-card.unavailable {
    opacity: 0.6;
}

.menu-card.unavailable .menu-card-image::after {
    content: 'Habis';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 1.25rem;
    border: 3px dashed white;
    margin: 0.5rem;
}

/* Responsive */
@media (max-width: 480px) {
    .menu-card-image {
        height: 120px;
    }
    
    .menu-card-content {
        padding: 0.875rem;
    }
    
    .menu-card-title {
        font-size: 0.9375rem;
    }
    
    .menu-card-footer .btn {
        width: 38px;
        height: 38px;
        font-size: 1.25rem;
    }
}
</style>
