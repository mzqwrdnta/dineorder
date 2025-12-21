<template>
    <div class="home-page">
        <!-- Decorative Background -->
        <div class="home-decorations">
            <div class="deco-blob blob-1"></div>
            <div class="deco-blob blob-2"></div>
            <div class="deco-blob blob-3"></div>
        </div>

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
                <div class="hero-emoji floating">
                    🍕
                </div>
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
                                <span class="btn-arrow">→</span>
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
                    <div class="feature-card card-mint">
                        <div class="feature-number">1</div>
                        <div class="feature-icon">📱</div>
                        <h4>Scan / Input Meja</h4>
                        <p>Scan QR code di meja atau masukkan nomor meja</p>
                    </div>
                    <div class="feature-card card-peach">
                        <div class="feature-number">2</div>
                        <div class="feature-icon">🍔</div>
                        <h4>Pilih Menu</h4>
                        <p>Telusuri menu dan pilih makanan favorit Anda</p>
                    </div>
                    <div class="feature-card card-lavender">
                        <div class="feature-number">3</div>
                        <div class="feature-icon">✨</div>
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
    background: linear-gradient(180deg, var(--bg-cream) 0%, white 100%);
    position: relative;
    overflow-x: hidden;
}

/* Decorative blobs */
.home-decorations {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 0;
}

.deco-blob {
    position: absolute;
    border-radius: 50%;
    opacity: 0.5;
    filter: blur(60px);
}

.blob-1 {
    width: 400px;
    height: 400px;
    background: var(--primary-200);
    top: -100px;
    right: -100px;
}

.blob-2 {
    width: 300px;
    height: 300px;
    background: var(--accent-200);
    bottom: 20%;
    left: -100px;
}

.blob-3 {
    width: 250px;
    height: 250px;
    background: var(--secondary-200);
    bottom: -50px;
    right: 20%;
}

.home-header {
    padding: 1.5rem;
    display: flex;
    justify-content: center;
    position: relative;
    z-index: 1;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.logo-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--primary-100) 0%, var(--primary-200) 100%);
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.logo-text {
    font-size: 1.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary-600) 0%, var(--secondary-500) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero {
    text-align: center;
    padding: 2rem 1.5rem 2.5rem;
    position: relative;
    z-index: 1;
}

.hero-content {
    max-width: 480px;
    margin: 0 auto;
}

.hero-emoji {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    display: inline-block;
}

.floating {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

.hero-title {
    font-size: 2.25rem;
    font-weight: 800;
    color: var(--neutral-800);
    margin-bottom: 1rem;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.hero-subtitle {
    font-size: 1.0625rem;
    color: var(--neutral-500);
    line-height: 1.7;
}

.table-section {
    padding: 0 1rem;
    position: relative;
    z-index: 1;
}

.table-card {
    max-width: 480px;
    margin: 0 auto;
    background: white;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.table-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--neutral-800) 0%, var(--neutral-900) 100%);
    color: white;
}

.icon-wrapper {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary-400) 0%, var(--primary-500) 100%);
    border-radius: var(--radius-xl);
    font-size: 1.5rem;
}

.table-card-header h3 {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.table-card-header p {
    font-size: 0.875rem;
    opacity: 0.8;
}

.table-card-body {
    padding: 1.75rem;
}

.input-group {
    display: flex;
    gap: 0.875rem;
}

.table-input {
    flex: 1;
    padding: 1rem 1.25rem;
    font-size: 1.25rem;
    font-weight: 600;
    border: 2px solid var(--neutral-200);
    border-radius: var(--radius-xl);
    text-align: center;
    transition: all var(--transition-fast);
    color: var(--neutral-800);
}

.table-input::placeholder {
    color: var(--neutral-400);
    font-weight: 500;
}

.table-input:focus {
    outline: none;
    border-color: var(--primary-400);
    box-shadow: 0 0 0 4px var(--primary-100);
}

.btn-arrow {
    margin-left: 0.5rem;
    transition: transform var(--transition-normal);
}

.btn:hover .btn-arrow {
    transform: translateX(4px);
}

.features-section {
    padding: 4rem 1rem;
    position: relative;
    z-index: 1;
}

.section-title {
    text-align: center;
    margin-bottom: 2.5rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--neutral-800);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    max-width: 900px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .features-grid {
        grid-template-columns: 1fr;
        max-width: 360px;
    }
    
    .input-group {
        flex-direction: column;
    }
    
    .hero-title {
        font-size: 1.75rem;
    }
}

.feature-card {
    text-align: center;
    padding: 2rem 1.5rem;
    border-radius: var(--radius-2xl);
    position: relative;
    transition: transform var(--transition-normal);
}

.feature-card:hover {
    transform: translateY(-4px);
}

.feature-card.card-mint {
    background: linear-gradient(135deg, var(--primary-50) 0%, var(--primary-100) 100%);
    border: 1px solid var(--primary-200);
}

.feature-card.card-peach {
    background: linear-gradient(135deg, var(--accent-50) 0%, var(--accent-100) 100%);
    border: 1px solid var(--accent-200);
}

.feature-card.card-lavender {
    background: linear-gradient(135deg, var(--secondary-50) 0%, var(--secondary-100) 100%);
    border: 1px solid var(--secondary-200);
}

.feature-number {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--neutral-800) 0%, var(--neutral-900) 100%);
    color: white;
    border-radius: var(--radius-full);
    font-size: 0.875rem;
    font-weight: 700;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.feature-card h4 {
    font-size: 1.0625rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 0.5rem;
}

.feature-card p {
    font-size: 0.9375rem;
    color: var(--neutral-600);
    line-height: 1.5;
}

.home-footer {
    text-align: center;
    padding: 2.5rem 1rem;
    color: var(--neutral-400);
    font-size: 0.875rem;
    position: relative;
    z-index: 1;
}
</style>
