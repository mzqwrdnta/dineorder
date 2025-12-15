<template>
    <div id="app-container">
        <!-- Toast Container -->
        <div class="toast-container" v-if="toasts.length > 0">
            <div 
                v-for="toast in toasts" 
                :key="toast.id" 
                :class="['toast', toast.type]"
            >
                <span class="toast-icon">
                    {{ toast.type === 'success' ? '✓' : toast.type === 'error' ? '✕' : '⚠' }}
                </span>
                <span>{{ toast.message }}</span>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div v-if="isLoading" class="loading-overlay">
            <div class="spinner"></div>
        </div>

        <!-- Router View -->
        <router-view v-slot="{ Component }">
            <transition name="fade" mode="out-in">
                <component :is="Component" />
            </transition>
        </router-view>
    </div>
</template>

<script>
import { ref, provide } from 'vue';

export default {
    name: 'App',
    setup() {
        const toasts = ref([]);
        const isLoading = ref(false);

        const showToast = (message, type = 'success', duration = 3000) => {
            const id = Date.now();
            toasts.value.push({ id, message, type });
            
            setTimeout(() => {
                const index = toasts.value.findIndex(t => t.id === id);
                if (index > -1) {
                    toasts.value.splice(index, 1);
                }
            }, duration);
        };

        const setLoading = (status) => {
            isLoading.value = status;
        };

        // Provide to all components
        provide('showToast', showToast);
        provide('setLoading', setLoading);

        return {
            toasts,
            isLoading,
            showToast,
            setLoading,
        };
    },
};
</script>

<style scoped>
.loading-overlay {
    position: fixed;
    inset: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 500;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
