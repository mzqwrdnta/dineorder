import { defineStore } from 'pinia';
import axios from 'axios';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        tableNumber: null,
        customerName: '',
        customerPhone: '',
        notes: '',
        isDrawerOpen: false,
        // Tax settings
        taxEnabled: true,
        taxRate: 11,
        serviceChargeEnabled: false,
        serviceChargeRate: 0,
        taxSettingsLoaded: false,
    }),

    getters: {
        itemCount: (state) => {
            return state.items.reduce((total, item) => total + item.quantity, 0);
        },

        subtotal: (state) => {
            return state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
        },

        tax: (state) => {
            if (!state.taxEnabled) return 0;
            const subtotal = state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
            return subtotal * (state.taxRate / 100);
        },

        serviceCharge: (state) => {
            if (!state.serviceChargeEnabled) return 0;
            const subtotal = state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
            return subtotal * (state.serviceChargeRate / 100);
        },

        total: (state) => {
            const subtotal = state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
            const tax = state.taxEnabled ? subtotal * (state.taxRate / 100) : 0;
            const serviceCharge = state.serviceChargeEnabled ? subtotal * (state.serviceChargeRate / 100) : 0;
            return subtotal + tax + serviceCharge;
        },

        isEmpty: (state) => state.items.length === 0,
    },

    actions: {
        async fetchTaxSettings() {
            if (this.taxSettingsLoaded) return;

            try {
                const response = await axios.get('/api/public/settings/tax');
                if (response.data.success) {
                    const data = response.data.data;
                    this.taxEnabled = data.tax_enabled;
                    this.taxRate = data.tax_rate;
                    this.serviceChargeEnabled = data.service_charge_enabled;
                    this.serviceChargeRate = data.service_charge_rate;
                    this.taxSettingsLoaded = true;
                }
            } catch (error) {
                console.error('Failed to fetch tax settings:', error);
                // Keep defaults if fetch fails
            }
        },

        setTableNumber(tableNumber) {
            this.tableNumber = tableNumber;
        },

        addItem(menuItem) {
            const existingItem = this.items.find(item => item.id === menuItem.id);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                this.items.push({
                    id: menuItem.id,
                    name: menuItem.name,
                    price: menuItem.final_price || menuItem.price,
                    originalPrice: menuItem.price,
                    image: menuItem.image_url,
                    quantity: 1,
                    notes: '',
                });
            }
        },

        removeItem(itemId) {
            const index = this.items.findIndex(item => item.id === itemId);
            if (index > -1) {
                this.items.splice(index, 1);
            }
        },

        updateQuantity(itemId, quantity) {
            const item = this.items.find(item => item.id === itemId);
            if (item) {
                if (quantity <= 0) {
                    this.removeItem(itemId);
                } else {
                    item.quantity = quantity;
                }
            }
        },

        incrementQuantity(itemId) {
            const item = this.items.find(item => item.id === itemId);
            if (item) {
                item.quantity += 1;
            }
        },

        decrementQuantity(itemId) {
            const item = this.items.find(item => item.id === itemId);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    this.removeItem(itemId);
                }
            }
        },

        updateItemNotes(itemId, notes) {
            const item = this.items.find(item => item.id === itemId);
            if (item) {
                item.notes = notes;
            }
        },

        setCustomerInfo(name, phone) {
            this.customerName = name;
            this.customerPhone = phone;
        },

        setNotes(notes) {
            this.notes = notes;
        },

        openDrawer() {
            this.isDrawerOpen = true;
        },

        closeDrawer() {
            this.isDrawerOpen = false;
        },

        toggleDrawer() {
            this.isDrawerOpen = !this.isDrawerOpen;
        },

        clearCart() {
            this.items = [];
            this.notes = '';
        },

        async submitOrder(tableId) {
            if (this.items.length === 0) {
                throw new Error('Keranjang kosong');
            }

            const orderData = {
                table_id: tableId,
                customer_name: this.customerName,
                customer_phone: this.customerPhone,
                notes: this.notes,
                items: this.items.map(item => ({
                    menu_item_id: item.id,
                    quantity: item.quantity,
                    notes: item.notes,
                })),
            };

            const response = await axios.post('/api/public/orders', orderData);

            if (response.data.success) {
                this.clearCart();
                return response.data.data;
            }

            throw new Error(response.data.message || 'Gagal membuat pesanan');
        },
    },

    // Persist cart to localStorage
    persist: {
        key: 'dine-order-cart',
        storage: localStorage,
        paths: ['items', 'tableNumber', 'customerName', 'customerPhone', 'notes'],
    },
});
