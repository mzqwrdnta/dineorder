<template>
    <div class="order-page">
        <!-- Header -->
        <header class="app-header">
            <div class="header-content">
                <router-link to="/" class="logo">
                    <div class="logo-icon">🍽️</div>
                    <span class="logo-text">DineOrder</span>
                </router-link>
                <div class="header-actions">
                    <button class="btn btn-icon btn-ghost" @click="toggleSearch">
                        🔍
                    </button>
                </div>
            </div>
        </header>

        <!-- Loading State -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
            <p>Memuat menu...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="error-container">
            <div class="empty-state">
                <div class="empty-state-icon">😕</div>
                <h3 class="empty-state-title">{{ error }}</h3>
                <button class="btn btn-primary" @click="loadData">Coba Lagi</button>
            </div>
        </div>

        <!-- Main Content -->
        <main v-else class="order-main">
            <div class="container">
                <!-- Table Banner -->
                <div class="table-banner" v-if="table">
                    <div class="table-banner-icon">🪑</div>
                    <div class="table-banner-text">
                        <h3>Meja {{ table.table_number }}</h3>
                        <p>{{ table.location }} • Kapasitas {{ table.capacity }} orang</p>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="search-bar" v-if="showSearch">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        v-model="searchQuery"
                        placeholder="Cari menu..."
                        ref="searchInput"
                        @input="handleSearch"
                    >
                </div>

                <!-- Category Pills -->
                <div class="category-pills">
                    <button 
                        class="category-pill"
                        :class="{ active: !selectedCategory }"
                        @click="selectCategory(null)"
                    >
                        <span class="icon">📋</span>
                        Semua
                    </button>
                    <button 
                        v-for="category in categories" 
                        :key="category.id"
                        class="category-pill"
                        :class="{ active: selectedCategory === category.id }"
                        @click="selectCategory(category.id)"
                    >
                        <span class="icon">{{ category.icon || '🍴' }}</span>
                        {{ category.name }}
                    </button>
                </div>

                <!-- Featured Section -->
                <section v-if="!selectedCategory && !searchQuery && featuredItems.length > 0" class="section">
                    <h3 class="section-heading">✨ Menu Andalan</h3>
                    <div class="menu-grid stagger-list">
                        <MenuCard 
                            v-for="item in featuredItems" 
                            :key="item.id"
                            :item="item"
                            @click="openItemModal(item)"
                            @add-to-cart="addToCart(item)"
                        />
                    </div>
                </section>

                <!-- Menu Items -->
                <section class="section">
                    <h3 class="section-heading" v-if="selectedCategory">
                        {{ getCategoryName(selectedCategory) }}
                    </h3>
                    <h3 class="section-heading" v-else-if="searchQuery">
                        Hasil Pencarian "{{ searchQuery }}"
                    </h3>
                    <h3 class="section-heading" v-else>
                        📋 Semua Menu
                    </h3>

                    <div v-if="filteredItems.length === 0" class="empty-state">
                        <div class="empty-state-icon">🍽️</div>
                        <h3 class="empty-state-title">Menu tidak ditemukan</h3>
                        <p class="empty-state-description">
                            Coba cari dengan kata kunci lain atau pilih kategori berbeda
                        </p>
                    </div>

                    <div v-else class="menu-grid stagger-list">
                        <MenuCard 
                            v-for="item in filteredItems" 
                            :key="item.id"
                            :item="item"
                            @click="openItemModal(item)"
                            @add-to-cart="addToCart(item)"
                        />
                    </div>
                </section>
            </div>
        </main>

        <!-- Cart FAB -->
        <div 
            v-if="cartItemCount > 0" 
            class="cart-fab"
            @click="cart.openDrawer()"
        >
            <span>🛒</span>
            <span>Keranjang</span>
            <span class="count">{{ cartItemCount }}</span>
        </div>

        <!-- Cart Drawer -->
        <CartDrawer :table-id="table?.id" />

        <!-- Item Detail Modal -->
        <ItemModal 
            v-if="selectedItem"
            :item="selectedItem"
            @close="closeItemModal"
            @add-to-cart="handleAddToCart"
        />
    </div>
</template>

<script>
import { ref, computed, onMounted, inject, nextTick } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import { useCartStore } from '../stores/cart';
import { useMenuStore } from '../stores/menu';
import MenuCard from '../components/MenuCard.vue';
import CartDrawer from '../components/CartDrawer.vue';
import ItemModal from '../components/ItemModal.vue';

export default {
    name: 'OrderPage',
    components: {
        MenuCard,
        CartDrawer,
        ItemModal,
    },
    props: {
        tableNumber: {
            type: String,
            required: true,
        },
    },
    setup(props) {
        const route = useRoute();
        const cart = useCartStore();
        const menuStore = useMenuStore();
        const showToast = inject('showToast');

        const table = ref(null);
        const isLoading = ref(true);
        const error = ref(null);
        const showSearch = ref(false);
        const searchQuery = ref('');
        const selectedCategory = ref(null);
        const selectedItem = ref(null);
        const searchInput = ref(null);

        const categories = computed(() => menuStore.activeCategories);
        const featuredItems = computed(() => menuStore.featuredItems);
        const filteredItems = computed(() => {
            let items = menuStore.menuItems;

            if (selectedCategory.value) {
                items = items.filter(item => item.category_id === selectedCategory.value);
            }

            if (searchQuery.value) {
                const query = searchQuery.value.toLowerCase();
                items = items.filter(item => 
                    item.name.toLowerCase().includes(query) ||
                    (item.description && item.description.toLowerCase().includes(query))
                );
            }

            return items;
        });

        const cartItemCount = computed(() => cart.itemCount);

        const loadData = async () => {
            isLoading.value = true;
            error.value = null;

            try {
                // Fetch table info
                const tableResponse = await axios.get(`/api/public/tables/${props.tableNumber}`);
                if (tableResponse.data.success) {
                    table.value = tableResponse.data.data;
                    cart.setTableNumber(props.tableNumber);
                } else {
                    throw new Error(tableResponse.data.message);
                }

                // Fetch menu data
                await menuStore.fetchAll();
            } catch (err) {
                console.error('Error loading data:', err);
                error.value = err.response?.data?.message || 'Meja tidak ditemukan atau tidak aktif';
            } finally {
                isLoading.value = false;
            }
        };

        const toggleSearch = async () => {
            showSearch.value = !showSearch.value;
            if (showSearch.value) {
                await nextTick();
                searchInput.value?.focus();
            }
        };

        const handleSearch = () => {
            // Debounce search
        };

        const selectCategory = (categoryId) => {
            selectedCategory.value = categoryId;
        };

        const getCategoryName = (categoryId) => {
            const category = categories.value.find(c => c.id === categoryId);
            return category ? `${category.icon || '🍴'} ${category.name}` : '';
        };

        const openItemModal = (item) => {
            selectedItem.value = item;
        };

        const closeItemModal = () => {
            selectedItem.value = null;
        };

        const addToCart = (item) => {
            cart.addItem(item);
            showToast(`${item.name} ditambahkan ke keranjang`, 'success');
        };

        const handleAddToCart = (item, quantity) => {
            for (let i = 0; i < quantity; i++) {
                cart.addItem(item);
            }
            showToast(`${quantity}x ${item.name} ditambahkan ke keranjang`, 'success');
            closeItemModal();
        };

        onMounted(() => {
            loadData();
        });

        return {
            table,
            isLoading,
            error,
            showSearch,
            searchQuery,
            selectedCategory,
            selectedItem,
            searchInput,
            categories,
            featuredItems,
            filteredItems,
            cartItemCount,
            cart,
            loadData,
            toggleSearch,
            handleSearch,
            selectCategory,
            getCategoryName,
            openItemModal,
            closeItemModal,
            addToCart,
            handleAddToCart,
        };
    },
};
</script>

<style scoped>
.order-page {
    min-height: 100vh;
    padding-bottom: 100px;
}

.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    gap: 1rem;
    color: var(--neutral-500);
}

.error-container {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.order-main {
    padding-top: 1rem;
}

.section-heading {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 1.25rem;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
}

@media (max-width: 600px) {
    .menu-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
}

@media (max-width: 400px) {
    .menu-grid {
        grid-template-columns: 1fr;
    }
}
</style>
