<template>
    <div class="login-page">
        <!-- Decorative background -->
        <div class="login-decorations">
            <div class="deco-circle circle-1"></div>
            <div class="deco-circle circle-2"></div>
            <div class="deco-circle circle-3"></div>
            <div class="deco-circle circle-4"></div>
        </div>

        <div class="login-card card">
            <div class="login-header">
                <div class="logo-container">
                    <div class="logo-icon">🍽️</div>
                </div>
                <h1>Selamat Datang!</h1>
                <p>Masuk untuk mengelola restoran Anda</p>
            </div>

            <form @submit.prevent="handleLogin" class="login-form">
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">📧</span>
                        Email
                    </label>
                    <input 
                        type="email" 
                        v-model="form.email" 
                        class="form-input" 
                        placeholder="admin@dineorder.com"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">🔒</span>
                        Password
                    </label>
                    <input 
                        type="password" 
                        v-model="form.password" 
                        class="form-input" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div v-if="error" class="error-message">
                    <span class="error-icon">⚠️</span>
                    {{ error }}
                </div>

                <button 
                    type="submit" 
                    class="btn btn-primary btn-block" 
                    :disabled="isLoading"
                >
                    <span v-if="isLoading" class="spinner-sm"></span>
                    {{ isLoading ? 'Memproses...' : 'Masuk ke Dashboard' }}
                    <span v-if="!isLoading" class="btn-arrow">→</span>
                </button>
            </form>

            <div class="login-footer">
                <p>© 2024 DineOrder. Smart Restaurant Ordering.</p>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, reactive } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '../../stores/auth';

export default {
    name: 'AdminLogin',
    setup() {
        const router = useRouter();
        const route = useRoute();
        const authStore = useAuthStore();

        const form = reactive({
            email: '',
            password: '',
        });

        const isLoading = ref(false);
        const error = ref('');

        const handleLogin = async () => {
            isLoading.value = true;
            error.value = '';

            try {
                const success = await authStore.login(form.email, form.password);
                if (success) {
                    const redirect = route.query.redirect || { name: 'admin-dashboard' };
                    router.push(redirect);
                } else {
                    error.value = 'Email atau password salah';
                }
            } catch (e) {
                error.value = e.message || 'Terjadi kesalahan saat login';
            } finally {
                isLoading.value = false;
            }
        };

        return {
            form,
            isLoading,
            error,
            handleLogin,
        };
    },
};
</script>

<style scoped>
.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--bg-cream) 0%, var(--bg-soft) 100%);
    padding: 1rem;
    position: relative;
    overflow: hidden;
}

.login-decorations {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}

.deco-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.6;
}

.circle-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, var(--primary-200) 0%, var(--primary-300) 100%);
    top: -100px;
    left: -100px;
    animation: float 8s ease-in-out infinite;
}

.circle-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, var(--accent-200) 0%, var(--accent-300) 100%);
    bottom: -50px;
    right: -50px;
    animation: float 6s ease-in-out infinite;
    animation-delay: -2s;
}

.circle-3 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, var(--secondary-200) 0%, var(--secondary-300) 100%);
    top: 30%;
    right: 10%;
    animation: float 7s ease-in-out infinite;
    animation-delay: -4s;
}

.circle-4 {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--tertiary-200) 0%, var(--tertiary-300) 100%);
    bottom: 20%;
    left: 15%;
    animation: float 5s ease-in-out infinite;
    animation-delay: -1s;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

.login-card {
    width: 100%;
    max-width: 420px;
    padding: 3rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.5);
    position: relative;
    z-index: 1;
}

.login-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.logo-container {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-100) 0%, var(--primary-200) 100%);
    border-radius: var(--radius-2xl);
    margin-bottom: 1.5rem;
    box-shadow: 0 8px 24px -4px rgba(16, 185, 129, 0.2);
}

.logo-icon {
    font-size: 2.5rem;
}

.login-header h1 {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--neutral-800);
    margin-bottom: 0.5rem;
    letter-spacing: -0.02em;
}

.login-header p {
    color: var(--neutral-500);
    font-size: 0.9375rem;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.label-icon {
    font-size: 1rem;
}

.btn-block {
    width: 100%;
    margin-top: 0.75rem;
    height: 50px;
    font-size: 1rem;
}

.btn-arrow {
    margin-left: 0.5rem;
    transition: transform var(--transition-normal);
}

.btn-block:hover .btn-arrow {
    transform: translateX(4px);
}

.error-message {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: linear-gradient(135deg, var(--error-50) 0%, var(--pink-50) 100%);
    color: var(--error-600);
    border-radius: var(--radius-xl);
    font-size: 0.9375rem;
    font-weight: 500;
}

.error-icon {
    font-size: 1.25rem;
}

.spinner-sm {
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin-right: 0.5rem;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.login-footer {
    margin-top: 2.5rem;
    text-align: center;
}

.login-footer p {
    font-size: 0.8125rem;
    color: var(--neutral-400);
}
</style>
