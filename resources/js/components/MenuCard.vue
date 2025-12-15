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
.menu-card-meta {
    margin-top: 0.5rem;
    font-size: 0.75rem;
    color: var(--neutral-400);
}
</style>
