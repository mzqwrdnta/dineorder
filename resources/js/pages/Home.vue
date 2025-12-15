<template>
    <div class="home-page">
        <!-- Header -->
        <header class="home-header">
            <div class="logo">
                <div class="logo-icon">🍽️</div>
                <span class="logo-text">DineOrder</span>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1 class="hero-title">Pesan Langsung dari Meja Anda</h1>
                <p class="hero-subtitle">
                    Scan QR code atau masukkan nomor meja untuk mulai memesan. 
                    Tanpa antri, tanpa ribet.
                </p>
            </div>
        </section>

        <!-- Table Input Section -->
        <section class="table-section">
            <div class="container">
                <div class="table-card">
                    <div class="table-card-header">
                        <div class="icon-wrapper">
                            <span>🪑</span>
                        </div>
                        <div>
                            <h3>Nomor Meja</h3>
                            <p>Masukkan nomor meja Anda untuk melihat menu</p>
                        </div>
                    </div>
                    <div class="table-card-body">
                        <div class="input-group">
                            <input 
                                type="text" 
                                v-model="tableNumber"
                                placeholder="Contoh: 1, 2, 3..."
                                class="table-input"
                                @keyup.enter="goToOrder"
                            >
                            <button 
                                class="btn btn-primary btn-lg"
                                @click="goToOrder"
                                :disabled="!tableNumber"
                            >
                                Lihat Menu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Cara Memesan</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-number">1</div>
                        <h4>Scan / Input Meja</h4>
                        <p>Scan QR code di meja atau masukkan nomor meja</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-number">2</div>
                        <h4>Pilih Menu</h4>
                        <p>Telusuri menu dan pilih makanan favorit Anda</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-number">3</div>
                        <h4>Pesan & Nikmati</h4>
                        <p>Konfirmasi pesanan dan tunggu disajikan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="home-footer">
            <p>© 2024 DineOrder. Smart Restaurant Ordering.</p>
        </footer>
    </div>
</template>

<script>
import { ref } from 'vue';
import { useRouter } from 'vue-router';

export default {
    name: 'Home',
    setup() {
        const router = useRouter();
        const tableNumber = ref('');

        const goToOrder = () => {
            if (tableNumber.value) {
                router.push(`/order/${tableNumber.value}`);
            }
        };

        return {
            tableNumber,
            goToOrder,
        };
    },
};
</script>

<style scoped>
.home-page {
    min-height: 100vh;
    background: linear-gradient(180deg, var(--neutral-50) 0%, white 100%);
}

.home-header {
    padding: 1.25rem;
    display: flex;
    justify-content: center;
}

.hero {
    text-align: center;
    padding: 3rem 1.5rem 2rem;
}

.hero-content {
    max-width: 480px;
    margin: 0 auto;
}

.hero-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--neutral-900);
    margin-bottom: 0.75rem;
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1rem;
    color: var(--neutral-500);
    line-height: 1.6;
}

.table-section {
    padding: 0 1rem;
}

.table-card {
    max-width: 480px;
    margin: 0 auto;
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    border: 1px solid var(--neutral-200);
}

.table-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    background: var(--neutral-900);
    color: white;
}

.icon-wrapper {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.15);
    border-radius: var(--radius-lg);
    font-size: 1.25rem;
}

.table-card-header h3 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.125rem;
}

.table-card-header p {
    font-size: 0.8125rem;
    opacity: 0.8;
}

.table-card-body {
    padding: 1.5rem;
}

.input-group {
    display: flex;
    gap: 0.75rem;
}

.table-input {
    flex: 1;
    padding: 0.875rem 1rem;
    font-size: 1.125rem;
    font-weight: 500;
    border: 2px solid var(--neutral-200);
    border-radius: var(--radius-lg);
    text-align: center;
    transition: all var(--transition-fast);
}

.table-input:focus {
    outline: none;
    border-color: var(--neutral-900);
}

.features-section {
    padding: 4rem 1rem;
}

.section-title {
    text-align: center;
    margin-bottom: 2rem;
    font-size: 1.25rem;
    color: var(--neutral-700);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    max-width: 800px;
    margin: 0 auto;
}

@media (max-width: 700px) {
    .features-grid {
        grid-template-columns: 1fr;
        max-width: 360px;
    }
    
    .input-group {
        flex-direction: column;
    }
    
    .hero-title {
        font-size: 1.625rem;
    }
}

.feature-card {
    text-align: center;
    padding: 1.5rem;
}

.feature-number {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--neutral-900);
    color: white;
    border-radius: var(--radius-full);
    font-size: 1rem;
    font-weight: 700;
    margin: 0 auto 1rem;
}

.feature-card h4 {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--neutral-800);
    margin-bottom: 0.5rem;
}

.feature-card p {
    font-size: 0.8125rem;
    color: var(--neutral-500);
    line-height: 1.5;
}

.home-footer {
    text-align: center;
    padding: 2rem 1rem;
    color: var(--neutral-400);
    font-size: 0.8125rem;
}
</style>
