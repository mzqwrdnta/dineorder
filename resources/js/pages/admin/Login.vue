<template>
    <div class="login-page">
        <div class="login-card card">
            <div class="login-header">
                <div class="logo">🍽️</div>
                <h1>Admin Login</h1>
                <p>Masuk untuk mengelola restoran</p>
            </div>

            <form @submit.prevent="handleLogin" class="login-form">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        v-model="form.email" 
                        class="form-input" 
                        placeholder="admin@example.com"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        v-model="form.password" 
                        class="form-input" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div v-if="error" class="error-message">
                    {{ error }}
                </div>

                <button 
                    type="submit" 
                    class="btn btn-primary btn-block" 
                    :disabled="isLoading"
                >
                    <span v-if="isLoading" class="spinner-sm"></span>
                    {{ isLoading ? 'Memproses...' : 'Masuk' }}
                </button>
            </form>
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
    background-color: var(--neutral-50);
    padding: 1rem;
}

.login-card {
    width: 100%;
    max-width: 400px;
    padding: 2.5rem;
}

.login-header {
    text-align: center;
    margin-bottom: 2rem;
}

.logo {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.login-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--neutral-900);
    margin-bottom: 0.5rem;
}

.login-header p {
    color: var(--neutral-500);
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.btn-block {
    width: 100%;
    margin-top: 0.5rem;
    height: 42px;
}

.error-message {
    padding: 0.75rem;
    background-color: var(--error-50);
    color: var(--error-600);
    border-radius: var(--radius);
    font-size: 0.875rem;
    text-align: center;
}

.spinner-sm {
    width: 1rem;
    height: 1rem;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
