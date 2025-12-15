import { defineStore } from 'pinia';
import axios from 'axios';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        isAuthenticated: false,
        isLoading: true,
    }),

    getters: {
        isAdmin: (state) => state.isAuthenticated && state.user !== null,
    },

    actions: {
        async checkAuth() {
            this.isLoading = true;
            try {
                const response = await axios.get('/api/auth/check');
                this.isAuthenticated = response.data.authenticated;
                this.user = response.data.user;
            } catch (error) {
                this.isAuthenticated = false;
                this.user = null;
            } finally {
                this.isLoading = false;
            }
        },

        async login(email, password) {
            try {
                // CSRF is disabled for login route for simplicity
                // await axios.get('/sanctum/csrf-cookie').catch(() => { });

                const response = await axios.post('/api/auth/login', { email, password });
                if (response.data.success) {
                    this.isAuthenticated = true;
                    this.user = response.data.user;
                    this.isLoading = false; // Important: user is loaded
                    return true;
                }
            } catch (error) {
                this.isAuthenticated = false;
                this.user = null;
                throw error;
            }
        },

        async logout() {
            try {
                await axios.post('/api/auth/logout');
            } finally {
                this.isAuthenticated = false;
                this.user = null;
            }
        },

        setUser(user) {
            this.user = user;
            this.isAuthenticated = !!user;
        },
    },
});
