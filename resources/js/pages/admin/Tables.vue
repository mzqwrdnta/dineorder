<template>
    <div class="admin-page">
        <div class="page-header">
            <div>
                <h1>Manajemen Meja</h1>
                <p class="page-subtitle">Kelola meja dan QR Code</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline" @click="showBulkModal = true">
                    <span>📦</span> Bulk Create
                </button>
                <button class="btn btn-primary" @click="openModal()">
                    <span>+</span> Tambah Meja
                </button>
            </div>
        </div>

        <!-- Stats -->
        <div class="table-stats">
            <div class="stat-item">
                <span class="stat-value text-success">{{ tables.filter(t => t.status === 'available').length }}</span>
                <span class="stat-label">Tersedia</span>
            </div>
            <div class="stat-item">
                <span class="stat-value text-warning">{{ tables.filter(t => t.status === 'occupied').length }}</span>
                <span class="stat-label">Terisi</span>
            </div>
            <div class="stat-item">
                <span class="stat-value text-info">{{ tables.filter(t => t.status === 'reserved').length }}</span>
                <span class="stat-label">Direservasi</span>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
        </div>

        <!-- Tables Grid -->
        <div v-else class="tables-grid">
            <div 
                v-for="table in tables" 
                :key="table.id"
                class="table-card"
                :class="[table.status, { inactive: !table.is_active }]"
            >
                <div class="table-number">{{ table.table_number }}</div>
                <div class="table-info">
                    <span class="capacity">👥 {{ table.capacity }}</span>
                    <span class="location">{{ table.location || '-' }}</span>
                </div>
                <div class="table-status">
                    <select 
                        v-model="table.status"
                        @change="updateStatus(table)"
                        class="status-select"
                    >
                        <option value="available">🟢 Tersedia</option>
                        <option value="occupied">🟡 Terisi</option>
                        <option value="reserved">🔵 Direservasi</option>
                    </select>
                </div>
                <div class="table-actions">
                    <button 
                        class="btn btn-ghost btn-sm" 
                        @click="showQrCode(table)"
                        title="Lihat QR Code"
                    >
                        📱
                    </button>
                    <button 
                        class="btn btn-ghost btn-sm" 
                        @click="openModal(table)"
                        title="Edit"
                    >
                        ✏️
                    </button>
                    <button 
                        class="btn btn-ghost btn-sm" 
                        @click="deleteTable(table)"
                        title="Hapus"
                    >
                        🗑️
                    </button>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && tables.length === 0" class="empty-state">
            <div class="empty-state-icon">🪑</div>
            <h3 class="empty-state-title">Belum ada meja</h3>
            <button class="btn btn-primary" @click="showBulkModal = true">Buat Meja</button>
        </div>

        <!-- Edit Modal -->
        <div class="modal-overlay" :class="{ active: showModal }" @click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <h3>{{ editingTable ? 'Edit Meja' : 'Tambah Meja' }}</h3>
                    <button class="btn btn-icon btn-ghost btn-sm" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nomor Meja *</label>
                        <input 
                            type="text" 
                            v-model="form.table_number"
                            class="form-input"
                            placeholder="Contoh: 1, A1, VIP-1"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kapasitas *</label>
                        <input 
                            type="number" 
                            v-model.number="form.capacity"
                            class="form-input"
                            placeholder="4"
                            min="1"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi</label>
                        <select v-model="form.location" class="form-input form-select">
                            <option value="">Pilih Lokasi</option>
                            <option value="Indoor">Indoor</option>
                            <option value="Outdoor">Outdoor</option>
                            <option value="VIP">VIP</option>
                            <option value="Rooftop">Rooftop</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="form.is_active">
                            <span>Meja Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="closeModal">Batal</button>
                    <button 
                        class="btn btn-primary" 
                        @click="saveTable"
                        :disabled="!form.table_number || !form.capacity || isSaving"
                    >
                        {{ isSaving ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Create Modal -->
        <div class="modal-overlay" :class="{ active: showBulkModal }" @click.self="showBulkModal = false">
            <div class="modal">
                <div class="modal-header">
                    <h3>Buat Meja Massal</h3>
                    <button class="btn btn-icon btn-ghost btn-sm" @click="showBulkModal = false">✕</button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Dari Nomor *</label>
                            <input 
                                type="number" 
                                v-model.number="bulkForm.start_number"
                                class="form-input"
                                min="1"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sampai Nomor *</label>
                            <input 
                                type="number" 
                                v-model.number="bulkForm.end_number"
                                class="form-input"
                                min="1"
                            >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kapasitas *</label>
                        <input 
                            type="number" 
                            v-model.number="bulkForm.capacity"
                            class="form-input"
                            min="1"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi</label>
                        <select v-model="bulkForm.location" class="form-input form-select">
                            <option value="">Pilih Lokasi</option>
                            <option value="Indoor">Indoor</option>
                            <option value="Outdoor">Outdoor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="showBulkModal = false">Batal</button>
                    <button 
                        class="btn btn-primary" 
                        @click="bulkCreate"
                        :disabled="isSaving"
                    >
                        {{ isSaving ? 'Membuat...' : 'Buat Meja' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- QR Code Modal -->
        <div class="modal-overlay" :class="{ active: showQrModal }" @click.self="showQrModal = false">
            <div class="modal qr-modal">
                <div class="modal-header">
                    <h3>QR Code Meja {{ selectedTable?.table_number }}</h3>
                    <button class="btn btn-icon btn-ghost btn-sm" @click="showQrModal = false">✕</button>
                </div>
                <div class="modal-body qr-body">
                    <div class="qr-container" ref="qrContainer"></div>
                    <p class="qr-url">{{ selectedTable?.order_url }}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" @click="downloadQr">
                        📥 Download QR
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, inject, nextTick } from 'vue';
import axios from 'axios';
import QRCode from 'qrcode';

export default {
    name: 'AdminTables',
    setup() {
        const showToast = inject('showToast');
        
        const tables = ref([]);
        const isLoading = ref(true);
        const showModal = ref(false);
        const showBulkModal = ref(false);
        const showQrModal = ref(false);
        const editingTable = ref(null);
        const selectedTable = ref(null);
        const isSaving = ref(false);
        const qrContainer = ref(null);

        const form = ref({
            table_number: '',
            capacity: 4,
            location: '',
            is_active: true,
        });

        const bulkForm = ref({
            start_number: 1,
            end_number: 10,
            capacity: 4,
            location: '',
        });

        const fetchTables = async () => {
            try {
                const response = await axios.get('/api/admin/tables');
                if (response.data.success) {
                    tables.value = response.data.data;
                }
            } catch (error) {
                showToast('Gagal memuat data meja', 'error');
            } finally {
                isLoading.value = false;
            }
        };

        const openModal = (table = null) => {
            editingTable.value = table;
            if (table) {
                form.value = {
                    table_number: table.table_number,
                    capacity: table.capacity,
                    location: table.location || '',
                    is_active: table.is_active,
                };
            } else {
                form.value = {
                    table_number: '',
                    capacity: 4,
                    location: '',
                    is_active: true,
                };
            }
            showModal.value = true;
        };

        const closeModal = () => {
            showModal.value = false;
            editingTable.value = null;
        };

        const saveTable = async () => {
            if (!form.value.table_number || !form.value.capacity) return;

            isSaving.value = true;
            try {
                if (editingTable.value) {
                    await axios.put(`/api/admin/tables/${editingTable.value.id}`, form.value);
                    showToast('Meja berhasil diperbarui', 'success');
                } else {
                    await axios.post('/api/admin/tables', form.value);
                    showToast('Meja berhasil ditambahkan', 'success');
                }
                closeModal();
                fetchTables();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal menyimpan meja', 'error');
            } finally {
                isSaving.value = false;
            }
        };

        const bulkCreate = async () => {
            isSaving.value = true;
            try {
                const response = await axios.post('/api/admin/tables/bulk-create', bulkForm.value);
                showToast(response.data.message, 'success');
                showBulkModal.value = false;
                fetchTables();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal membuat meja', 'error');
            } finally {
                isSaving.value = false;
            }
        };

        const updateStatus = async (table) => {
            try {
                await axios.patch(`/api/admin/tables/${table.id}/status`, {
                    status: table.status,
                });
                showToast('Status meja diperbarui', 'success');
            } catch (error) {
                showToast('Gagal mengubah status', 'error');
            }
        };

        const deleteTable = async (table) => {
            if (!confirm(`Yakin ingin menghapus meja ${table.table_number}?`)) return;

            try {
                await axios.delete(`/api/admin/tables/${table.id}`);
                showToast('Meja berhasil dihapus', 'success');
                fetchTables();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal menghapus meja', 'error');
            }
        };

        const showQrCode = async (table) => {
            selectedTable.value = table;
            showQrModal.value = true;
            
            await nextTick();
            
            if (qrContainer.value) {
                qrContainer.value.innerHTML = '';
                const canvas = document.createElement('canvas');
                qrContainer.value.appendChild(canvas);
                
                await QRCode.toCanvas(canvas, table.order_url, {
                    width: 250,
                    margin: 2,
                    color: {
                        dark: '#1a1a1a',
                        light: '#ffffff',
                    },
                });
            }
        };

        const downloadQr = async () => {
            if (!selectedTable.value) return;
            
            const canvas = document.createElement('canvas');
            await QRCode.toCanvas(canvas, selectedTable.value.order_url, {
                width: 500,
                margin: 2,
            });
            
            const link = document.createElement('a');
            link.download = `qr-meja-${selectedTable.value.table_number}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        };

        onMounted(() => {
            fetchTables();
        });

        return {
            tables,
            isLoading,
            showModal,
            showBulkModal,
            showQrModal,
            editingTable,
            selectedTable,
            isSaving,
            form,
            bulkForm,
            qrContainer,
            openModal,
            closeModal,
            saveTable,
            bulkCreate,
            updateStatus,
            deleteTable,
            showQrCode,
            downloadQr,
        };
    },
};
</script>

<style scoped>
.admin-page {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}

.page-header h1 {
    font-size: 1.75rem;
    margin-bottom: 0.25rem;
}

.page-subtitle {
    color: var(--neutral-500);
}

.header-actions {
    display: flex;
    gap: 0.75rem;
}

/* Stats - Memphis Style */
.table-stats {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    padding: 1rem 1.5rem;
    background: white;
    border-radius: 1rem;
    border: 3px solid #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 900;
}

.stat-label {
    font-size: 0.875rem;
    font-weight: 700;
    color: #525252;
}

.loading-container {
    display: flex;
    justify-content: center;
    padding: 4rem;
}

/* Table Cards Grid */
.tables-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
}

/* Table Card - Memphis Style */
.table-card {
    background: white;
    border-radius: 1.25rem;
    padding: 1.25rem;
    text-align: center;
    border: 3px solid #1a1a1a;
    box-shadow: 4px 4px 0 0 #1a1a1a;
    transition: all 0.15s ease;
}

.table-card:hover {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 0 #1a1a1a;
}

.table-card.available {
    border-color: var(--success-500);
    box-shadow: 4px 4px 0 0 var(--success-500);
}

.table-card.occupied {
    border-color: var(--bg-coral);
    box-shadow: 4px 4px 0 0 var(--bg-coral);
}

.table-card.reserved {
    border-color: var(--bg-cyan);
    box-shadow: 4px 4px 0 0 var(--bg-cyan);
}

.table-card.inactive {
    opacity: 0.5;
}

.table-number {
    font-size: 2rem;
    font-weight: 900;
    color: #1a1a1a;
    margin-bottom: 0.5rem;
}

.table-info {
    display: flex;
    justify-content: center;
    gap: 1rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #525252;
    margin-bottom: 0.75rem;
}

/* Status Select - Memphis */
.status-select {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 2px solid #1a1a1a;
    border-radius: 2rem;
    font-size: 0.8125rem;
    font-weight: 700;
    cursor: pointer;
    margin-bottom: 0.75rem;
    background: white;
}

.status-select:focus {
    outline: none;
    box-shadow: 2px 2px 0 0 #1a1a1a;
}

.table-actions {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.table-actions .btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    background: white;
    border: 2px solid #1a1a1a;
    box-shadow: 2px 2px 0 0 #1a1a1a;
    transition: all 0.15s ease;
}

.table-actions .btn:hover {
    transform: translate(-1px, -1px);
    box-shadow: 3px 3px 0 0 #1a1a1a;
    background: var(--bg-yellow);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-weight: 700;
}

.checkbox-label input {
    width: 20px;
    height: 20px;
    accent-color: var(--bg-coral);
}

.qr-modal .qr-body {
    text-align: center;
}

.qr-container {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;
    padding: 1rem;
    background: white;
    border: 3px solid #1a1a1a;
    border-radius: 1rem;
}

.qr-url {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #525252;
    word-break: break-all;
}

@media (max-width: 600px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .header-actions {
        width: 100%;
    }
    
    .header-actions .btn {
        flex: 1;
    }
    
    .table-stats {
        flex-wrap: wrap;
    }
    
    .tables-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Modal Overlay & Popup - Memphis Style */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s ease;
    padding: 1rem;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

.modal {
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 8px 8px 0 0 #1a1a1a;
    max-width: 480px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    transform: scale(0.9) translateY(20px);
    opacity: 0;
    transition: all 0.2s ease;
}

.modal-overlay.active .modal {
    transform: scale(1) translateY(0);
    opacity: 1;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    background: var(--bg-cyan);
    border-bottom: 3px solid #1a1a1a;
    border-radius: calc(1.5rem - 3px) calc(1.5rem - 3px) 0 0;
}

.modal-header h3 {
    font-size: 1.25rem;
    font-weight: 900;
    color: #1a1a1a;
    margin: 0;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    border-top: 3px dashed #e5e5e5;
    background: var(--bg-yellow);
    border-radius: 0 0 calc(1.5rem - 3px) calc(1.5rem - 3px);
}

/* Empty State - Memphis */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: white;
    border-radius: 1.5rem;
    border: 3px solid #1a1a1a;
    box-shadow: 5px 5px 0 0 #1a1a1a;
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    display: block;
}

.empty-state-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 1rem;
}
</style>
