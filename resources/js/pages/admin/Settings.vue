<template>
    <div class="admin-page">
        <div class="page-header">
            <div class="header-info">
                <div class="header-icon">⚙️</div>
                <div>
                    <h1>Pengaturan</h1>
                    <p class="page-subtitle">Kelola pengaturan restoran dan pajak</p>
                </div>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
        </div>

        <!-- Settings Form -->
        <div v-else class="settings-container">
            <!-- Tax Settings Card -->
            <div class="settings-card">
                <div class="card-header">
                    <div class="card-icon">💰</div>
                    <div>
                        <h3>Pengaturan Pajak</h3>
                        <p>Atur pajak dan service charge untuk pesanan</p>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Tax Toggle -->
                    <div class="setting-item">
                        <div class="setting-info">
                            <label class="setting-label">Aktifkan Pajak</label>
                            <span class="setting-description">Tambahkan pajak ke setiap pesanan</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" v-model="taxSettings.tax_enabled">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <!-- Tax Rate -->
                    <div class="setting-item" :class="{ disabled: !taxSettings.tax_enabled }">
                        <div class="setting-info">
                            <label class="setting-label">Persentase Pajak</label>
                            <span class="setting-description">Pajak yang dikenakan per pesanan</span>
                        </div>
                        <div class="percent-input">
                            <input 
                                type="number" 
                                v-model.number="taxSettings.tax_rate"
                                :disabled="!taxSettings.tax_enabled"
                                min="0"
                                max="100"
                                step="0.5"
                                class="form-input"
                            >
                            <span class="percent-symbol">%</span>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <!-- Service Charge Toggle -->
                    <div class="setting-item">
                        <div class="setting-info">
                            <label class="setting-label">Aktifkan Service Charge</label>
                            <span class="setting-description">Tambahkan biaya layanan ke pesanan</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" v-model="taxSettings.service_charge_enabled">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <!-- Service Charge Rate -->
                    <div class="setting-item" :class="{ disabled: !taxSettings.service_charge_enabled }">
                        <div class="setting-info">
                            <label class="setting-label">Persentase Service Charge</label>
                            <span class="setting-description">Biaya layanan per pesanan</span>
                        </div>
                        <div class="percent-input">
                            <input 
                                type="number" 
                                v-model.number="taxSettings.service_charge_rate"
                                :disabled="!taxSettings.service_charge_enabled"
                                min="0"
                                max="100"
                                step="0.5"
                                class="form-input"
                            >
                            <span class="percent-symbol">%</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="preview-total">
                        <span class="preview-label">Preview (contoh order Rp100.000):</span>
                        <div class="preview-breakdown">
                            <div class="preview-row">
                                <span>Subtotal</span>
                                <span>Rp100.000</span>
                            </div>
                            <div class="preview-row" v-if="taxSettings.tax_enabled">
                                <span>Pajak ({{ taxSettings.tax_rate }}%)</span>
                                <span>Rp{{ formatNumber(100000 * taxSettings.tax_rate / 100) }}</span>
                            </div>
                            <div class="preview-row" v-if="taxSettings.service_charge_enabled">
                                <span>Service ({{ taxSettings.service_charge_rate }}%)</span>
                                <span>Rp{{ formatNumber(100000 * taxSettings.service_charge_rate / 100) }}</span>
                            </div>
                            <div class="preview-row total">
                                <span>Total</span>
                                <span>Rp{{ formatNumber(calculatePreviewTotal()) }}</span>
                            </div>
                        </div>
                    </div>
                    <button 
                        class="btn btn-primary btn-lg"
                        @click="saveSettings"
                        :disabled="isSaving"
                    >
                        <span v-if="isSaving">Menyimpan...</span>
                        <span v-else>💾 Simpan Pengaturan</span>
                    </button>
                </div>
            </div>

            <!-- Quick Action Card -->
            <div class="settings-card info-card">
                <div class="card-header">
                    <div class="card-icon">📌</div>
                    <div>
                        <h3>Informasi</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-icon">ℹ️</span>
                        <p>Perubahan pajak akan berlaku untuk pesanan <strong>baru</strong>. Pesanan yang sudah ada tidak akan terpengaruh.</p>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">💡</span>
                        <p>Pajak PPN standar di Indonesia adalah <strong>11%</strong>.</p>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">🔒</span>
                        <p>Untuk menonaktifkan pajak sepenuhnya, matikan toggle "Aktifkan Pajak".</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, inject } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminSettings',
    setup() {
        const showToast = inject('showToast');

        const isLoading = ref(true);
        const isSaving = ref(false);

        const taxSettings = ref({
            tax_enabled: true,
            tax_rate: 11,
            service_charge_enabled: false,
            service_charge_rate: 5,
        });

        const fetchSettings = async () => {
            try {
                const response = await axios.get('/api/admin/settings/tax');
                if (response.data.success) {
                    taxSettings.value = response.data.data;
                }
            } catch (error) {
                console.error('Failed to fetch settings:', error);
                showToast('Gagal memuat pengaturan', 'error');
            } finally {
                isLoading.value = false;
            }
        };

        const saveSettings = async () => {
            isSaving.value = true;
            try {
                const response = await axios.post('/api/admin/settings/tax', taxSettings.value);
                if (response.data.success) {
                    taxSettings.value = response.data.data;
                    showToast('Pengaturan berhasil disimpan', 'success');
                }
            } catch (error) {
                console.error('Failed to save settings:', error);
                showToast(error.response?.data?.message || 'Gagal menyimpan pengaturan', 'error');
            } finally {
                isSaving.value = false;
            }
        };

        const formatNumber = (num) => {
            return new Intl.NumberFormat('id-ID').format(Math.round(num));
        };

        const calculatePreviewTotal = () => {
            let total = 100000;
            if (taxSettings.value.tax_enabled) {
                total += 100000 * taxSettings.value.tax_rate / 100;
            }
            if (taxSettings.value.service_charge_enabled) {
                total += 100000 * taxSettings.value.service_charge_rate / 100;
            }
            return total;
        };

        onMounted(() => {
            fetchSettings();
        });

        return {
            isLoading,
            isSaving,
            taxSettings,
            saveSettings,
            formatNumber,
            calculatePreviewTotal,
        };
    },
};
</script>

<style scoped>
.admin-page {
    max-width: 900px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
    background: white;
    padding: 1.5rem;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
}

.header-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--secondary-100) 0%, var(--secondary-200) 100%);
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.page-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: var(--neutral-800);
}

.page-subtitle {
    color: var(--neutral-500);
    font-size: 0.9375rem;
}

.loading-container {
    display: flex;
    justify-content: center;
    padding: 4rem;
}

.settings-container {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.settings-card {
    background: white;
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-card);
    overflow: hidden;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    border-bottom: 1px solid var(--neutral-100);
}

.card-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--primary-100) 0%, var(--primary-200) 100%);
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.card-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--neutral-800);
    margin-bottom: 0.25rem;
}

.card-header p {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.card-body {
    padding: 1.5rem;
}

.setting-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 0;
    border-bottom: 1px solid var(--neutral-100);
    transition: opacity 0.2s;
}

.setting-item:last-child {
    border-bottom: none;
}

.setting-item.disabled {
    opacity: 0.5;
}

.setting-info {
    flex: 1;
}

.setting-label {
    display: block;
    font-weight: 600;
    color: var(--neutral-800);
    margin-bottom: 0.25rem;
}

.setting-description {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

/* Toggle Switch */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
    cursor: pointer;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: var(--neutral-300);
    border-radius: 28px;
    transition: 0.3s;
}

.toggle-slider::before {
    content: '';
    position: absolute;
    height: 22px;
    width: 22px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    border-radius: 50%;
    transition: 0.3s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.toggle-switch input:checked + .toggle-slider {
    background: linear-gradient(135deg, var(--primary-400) 0%, var(--primary-500) 100%);
}

.toggle-switch input:checked + .toggle-slider::before {
    transform: translateX(24px);
}

/* Percent Input */
.percent-input {
    position: relative;
    width: 100px;
}

.percent-input .form-input {
    padding-right: 2rem;
    text-align: right;
    font-weight: 600;
}

.percent-symbol {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--neutral-500);
    font-weight: 600;
}

.divider {
    height: 1px;
    background: var(--neutral-200);
    margin: 1rem 0;
}

/* Card Footer */
.card-footer {
    padding: 1.5rem;
    background: linear-gradient(180deg, var(--neutral-50) 0%, white 100%);
    border-top: 1px solid var(--neutral-100);
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 2rem;
}

.preview-total {
    flex: 1;
}

.preview-label {
    font-size: 0.875rem;
    color: var(--neutral-500);
    margin-bottom: 0.75rem;
    display: block;
}

.preview-breakdown {
    background: white;
    padding: 1rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--neutral-200);
}

.preview-row {
    display: flex;
    justify-content: space-between;
    padding: 0.25rem 0;
    font-size: 0.875rem;
    color: var(--neutral-600);
}

.preview-row.total {
    border-top: 1px dashed var(--neutral-200);
    margin-top: 0.5rem;
    padding-top: 0.5rem;
    font-weight: 700;
    color: var(--primary-600);
    font-size: 1rem;
}

/* Info Card */
.info-card .card-icon {
    background: linear-gradient(135deg, var(--tertiary-100) 0%, var(--tertiary-200) 100%);
}

.info-item {
    display: flex;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--neutral-100);
}

.info-item:last-child {
    border-bottom: none;
}

.info-icon {
    font-size: 1.25rem;
    flex-shrink: 0;
}

.info-item p {
    font-size: 0.9375rem;
    color: var(--neutral-600);
    line-height: 1.5;
}

/* Responsive */
@media (max-width: 768px) {
    .card-footer {
        flex-direction: column;
        align-items: stretch;
    }
    
    .preview-total {
        margin-bottom: 1rem;
    }
    
    .setting-item {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .percent-input {
        width: 100%;
    }
}
</style>
