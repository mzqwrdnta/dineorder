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
                    <button class="btn-icon" @click="toggleSearch">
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
                    <div class="table-banner-content">
                        <div class="table-banner-icon">🪑</div>
                        <div class="table-banner-text">
                            <h3>Meja {{ table.table_number }}</h3>
                            <p>{{ table.location }} • Kapasitas {{ table.capacity }} orang</p>
                        </div>
                    </div>
                    <div class="table-banner-decoration"></div>
                </div>

                <!-- Search Bar -->
                <div class="search-bar" v-if="showSearch">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        v-model="searchQuery"
                        placeholder="Cari menu favorit Anda..."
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
                        <span class="pill-icon">📋</span>
                        <span class="pill-text">Semua</span>
                    </button>
                    <button 
                        v-for="category in categories" 
                        :key="category.id"
                        class="category-pill"
                        :class="{ active: selectedCategory === category.id }"
                        @click="selectCategory(category.id)"
                    >
                        <span class="pill-icon">{{ category.icon || '🍴' }}</span>
                        <span class="pill-text">{{ category.name }}</span>
                    </button>
                </div>

                <!-- Featured Section -->
                <section v-if="!selectedCategory && !searchQuery && featuredItems.length > 0" class="section">
                    <h3 class="section-heading">
                        <span class="heading-emoji">✨</span>
                        Menu Andalan
                    </h3>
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
                        <span class="heading-emoji">🔍</span>
                        Hasil Pencarian "{{ searchQuery }}"
                    </h3>
                    <h3 class="section-heading" v-else>
                        <span class="heading-emoji">📋</span>
                        Semua Menu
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
            <span class="cart-icon">🛒</span>
            <span class="cart-text">Keranjang</span>
            <span class="cart-count">{{ cartItemCount }}</span>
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

                // Fetch tax settings
                await cart.fetchTaxSettings();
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
    padding-bottom: 120px;
    background: var(--bg-yellow);
}

/* Header - Memphis Style */
.app-header {
    background: white;
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 3px solid #1a1a1a;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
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
    border-radius: var(--radius-lg);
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

.btn-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--radius-xl);
    background: white;
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    font-size: 1.25rem;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-icon:hover {
    transform: translate(-1px, -1px);
    box-shadow: 4px 4px 0 0 #1a1a1a;
}

.btn-icon:active {
    transform: translate(1px, 1px);
    box-shadow: 1px 1px 0 0 #1a1a1a;
}

/* Loading */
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

/* Main content */
.order-main {
    padding-top: 1.25rem;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Table Banner - Memphis Style */
.table-banner {
    background: var(--bg-cyan);
    border-radius: var(--radius-2xl);
    border: 3px solid #1a1a1a;
    box-shadow: 5px 5px 0 0 #1a1a1a;
    padding: 1.5rem;
    color: #1a1a1a;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.table-banner-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    z-index: 1;
}

.table-banner-icon {
    width: 56px;
    height: 56px;
    background: var(--bg-yellow);
    border-radius: var(--radius-xl);
    border: 3px solid #1a1a1a;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.table-banner-text h3 {
    font-size: 1.5rem;
    font-weight: 900;
    margin-bottom: 0.25rem;
}

.table-banner-text p {
    font-size: 0.9375rem;
    font-weight: 600;
    opacity: 0.9;
}

.table-banner-decoration {
    position: absolute;
    right: -30px;
    top: -30px;
    width: 120px;
    height: 120px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    border: 3px dashed rgba(0, 0, 0, 0.2);
}

/* Search Bar - Memphis */
.search-bar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: white;
    border: 3px solid #1a1a1a;
    border-radius: var(--radius-2xl);
    box-shadow: 4px 4px 0 0 #1a1a1a;
    padding: 0.875rem 1.25rem;
    margin-bottom: 1.25rem;
    transition: all 0.15s ease;
}

.search-bar:focus-within {
    background: var(--primary-100);
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.search-icon {
    font-size: 1.25rem;
}

.search-bar input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 1rem;
    font-weight: 600;
    color: #1a1a1a;
    outline: none;
}

.search-bar input::placeholder {
    color: var(--neutral-400);
    font-weight: 500;
}

/* Category Pills - Memphis Style */
.category-pills {
    display: flex;
    gap: 0.75rem;
    padding: 0.5rem 0;
    margin-bottom: 1.5rem;
    overflow-x: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.category-pills::-webkit-scrollbar {
    display: none;
}

.category-pill {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    border-radius: var(--radius-full);
    border: 3px solid #1a1a1a;
    background: white;
    box-shadow: 3px 3px 0 0 #1a1a1a;
    font-size: 0.9375rem;
    font-weight: 700;
    color: #1a1a1a;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}

.category-pill:hover {
    transform: translate(-1px, -1px);
    box-shadow: 4px 4px 0 0 #1a1a1a;
    background: var(--primary-100);
}

.category-pill:active {
    transform: translate(1px, 1px);
    box-shadow: 1px 1px 0 0 #1a1a1a;
}

.category-pill.active {
    background: var(--bg-coral);
    color: white;
    transform: translate(-1px, -1px);
    box-shadow: 4px 4px 0 0 #1a1a1a;
}

.pill-icon {
    font-size: 1.125rem;
}

/* Sections */
.section {
    margin-bottom: 2rem;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.375rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 1.25rem;
}

.heading-emoji {
    font-size: 1.25rem;
}

/* Menu Grid */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.25rem;
}

@media (max-width: 768px) {
    .menu-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
}

@media (max-width: 380px) {
    .menu-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
    }
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
    background: white;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
}

.empty-state-icon {
    font-size: 3.5rem;
    margin-bottom: 1rem;
}

.empty-state-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 0.5rem;
}

.empty-state-description {
    color: var(--neutral-500);
    font-size: 0.9375rem;
}

/* Cart FAB - Memphis Style */
.cart-fab {
    position: fixed;
    bottom: 1.5rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.75rem;
    background: var(--bg-coral);
    color: white;
    border-radius: var(--radius-full);
    border: 3px solid #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
    cursor: pointer;
    transition: all 0.15s ease;
    z-index: 50;
}

.cart-fab:hover {
    transform: translateX(-50%) translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.cart-fab:active {
    transform: translateX(-50%) translate(1px, 1px);
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

.cart-icon {
    font-size: 1.25rem;
}

.cart-text {
    font-weight: 800;
    font-size: 1rem;
}

.cart-count {
    background: var(--bg-yellow);
    color: #1a1a1a;
    padding: 0.25rem 0.625rem;
    border-radius: var(--radius-full);
    border: 2px solid #1a1a1a;
    font-weight: 900;
    font-size: 0.875rem;
}
</style>
