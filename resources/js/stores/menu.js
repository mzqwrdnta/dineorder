import { defineStore } from 'pinia';
import axios from 'axios';

export const useMenuStore = defineStore('menu', {
    state: () => ({
        categories: [],
        menuItems: [],
        featuredItems: [],
        popularItems: [],
        selectedCategory: null,
        searchQuery: '',
        isLoading: false,
        error: null,
    }),

    getters: {
        filteredItems: (state) => {
            let items = state.menuItems;

            // Filter by category
            if (state.selectedCategory) {
                items = items.filter(item => item.category_id === state.selectedCategory);
            }

            // Filter by search query
            if (state.searchQuery) {
                const query = state.searchQuery.toLowerCase();
                items = items.filter(item =>
                    item.name.toLowerCase().includes(query) ||
                    (item.description && item.description.toLowerCase().includes(query))
                );
            }

            return items;
        },

        activeCategories: (state) => {
            return state.categories.filter(cat => cat.is_active);
        },
    },

    actions: {
        async fetchCategories() {
            try {
                const response = await axios.get('/api/public/categories', {
                    params: { active_only: true }
                });
                if (response.data.success) {
                    this.categories = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch categories:', error);
                this.error = 'Gagal memuat kategori';
            }
        },

        async fetchMenuItems() {
            this.isLoading = true;
            try {
                const response = await axios.get('/api/public/menu', {
                    params: { available_only: true }
                });
                if (response.data.success) {
                    this.menuItems = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch menu items:', error);
                this.error = 'Gagal memuat menu';
            } finally {
                this.isLoading = false;
            }
        },

        async fetchFeaturedItems() {
            try {
                const response = await axios.get('/api/public/menu/featured');
                if (response.data.success) {
                    this.featuredItems = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch featured items:', error);
            }
        },

        async fetchPopularItems() {
            try {
                const response = await axios.get('/api/public/menu/popular');
                if (response.data.success) {
                    this.popularItems = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch popular items:', error);
            }
        },

        async fetchAll() {
            await Promise.all([
                this.fetchCategories(),
                this.fetchMenuItems(),
                this.fetchFeaturedItems(),
                this.fetchPopularItems(),
            ]);
        },

        setSelectedCategory(categoryId) {
            this.selectedCategory = categoryId;
        },

        setSearchQuery(query) {
            this.searchQuery = query;
        },

        clearFilters() {
            this.selectedCategory = null;
            this.searchQuery = '';
        },
    },
});
