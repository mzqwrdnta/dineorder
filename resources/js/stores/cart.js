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
            const subtotal = state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
            return subtotal * 0.11; // 11% tax
        },

        total: (state) => {
            const subtotal = state.items.reduce((total, item) => {
                return total + (item.price * item.quantity);
            }, 0);
            return subtotal + (subtotal * 0.11);
        },

        isEmpty: (state) => state.items.length === 0,
    },

    actions: {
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
