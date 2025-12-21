<template>
    <div class="admin-page">
        <div class="page-header">
            <div>
                <h1>Kategori Menu</h1>
                <p class="page-subtitle">Kelola kategori untuk menu restoran Anda</p>
            </div>
            <button class="btn btn-primary" @click="openModal()">
                <span>+</span> Tambah Kategori
            </button>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
        </div>

        <!-- Categories List -->
        <div v-else class="categories-grid">
            <div 
                v-for="category in categories" 
                :key="category.id"
                class="category-card"
                :class="{ inactive: !category.is_active }"
            >
                <div class="category-icon">{{ category.icon || '🍴' }}</div>
                <div class="category-info">
                    <h3>{{ category.name }}</h3>
                    <p>{{ category.description || 'Tidak ada deskripsi' }}</p>
                    <div class="category-meta">
                        <span class="badge" :class="category.is_active ? 'badge-success' : 'badge-error'">
                            {{ category.is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="item-count">
                            {{ category.menu_items_count || 0 }} menu
                        </span>
                    </div>
                </div>
                <div class="category-actions">
                    <button class="btn btn-ghost btn-sm" @click="openModal(category)">✏️</button>
                    <button class="btn btn-ghost btn-sm" @click="deleteCategory(category)">🗑️</button>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && categories.length === 0" class="empty-state">
            <div class="empty-state-icon">📁</div>
            <h3 class="empty-state-title">Belum ada kategori</h3>
            <p class="empty-state-description">Mulai dengan menambahkan kategori pertama</p>
            <button class="btn btn-primary" @click="openModal()">Tambah Kategori</button>
        </div>

        <!-- Modal -->
        <div class="modal-overlay" :class="{ active: showModal }" @click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <h3>{{ editingCategory ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
                    <button class="btn btn-icon btn-ghost btn-sm" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Kategori *</label>
                        <input 
                            type="text" 
                            v-model="form.name"
                            class="form-input"
                            placeholder="Contoh: Makanan Utama"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Icon (emoji)</label>
                        <input 
                            type="text" 
                            v-model="form.icon"
                            class="form-input"
                            placeholder="🍽️"
                            maxlength="4"
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea 
                            v-model="form.description"
                            class="form-input form-textarea"
                            placeholder="Deskripsi singkat kategori..."
                            rows="3"
                        ></textarea>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="form.is_active">
                            <span>Kategori Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="closeModal">Batal</button>
                    <button 
                        class="btn btn-primary" 
                        @click="saveCategory"
                        :disabled="!form.name || isSaving"
                    >
                        {{ isSaving ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, inject } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminCategories',
    setup() {
        const showToast = inject('showToast');
        const categories = ref([]);
        const isLoading = ref(true);
        const showModal = ref(false);
        const editingCategory = ref(null);
        const isSaving = ref(false);

        const form = ref({
            name: '',
            icon: '',
            description: '',
            is_active: true,
        });

        const fetchCategories = async () => {
            try {
                const response = await axios.get('/api/admin/categories');
                if (response.data.success) {
                    categories.value = response.data.data;
                }
            } catch (error) {
                showToast('Gagal memuat kategori', 'error');
            } finally {
                isLoading.value = false;
            }
        };

        const openModal = (category = null) => {
            editingCategory.value = category;
            if (category) {
                form.value = {
                    name: category.name,
                    icon: category.icon || '',
                    description: category.description || '',
                    is_active: category.is_active,
                };
            } else {
                form.value = {
                    name: '',
                    icon: '',
                    description: '',
                    is_active: true,
                };
            }
            showModal.value = true;
        };

        const closeModal = () => {
            showModal.value = false;
            editingCategory.value = null;
        };

        const saveCategory = async () => {
            if (!form.value.name) return;

            isSaving.value = true;
            try {
                if (editingCategory.value) {
                    await axios.put(`/api/admin/categories/${editingCategory.value.id}`, form.value);
                    showToast('Kategori berhasil diperbarui', 'success');
                } else {
                    await axios.post('/api/admin/categories', form.value);
                    showToast('Kategori berhasil ditambahkan', 'success');
                }
                closeModal();
                fetchCategories();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal menyimpan kategori', 'error');
            } finally {
                isSaving.value = false;
            }
        };

        const deleteCategory = async (category) => {
            if (!confirm(`Yakin ingin menghapus kategori "${category.name}"?`)) return;

            try {
                await axios.delete(`/api/admin/categories/${category.id}`);
                showToast('Kategori berhasil dihapus', 'success');
                fetchCategories();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal menghapus kategori', 'error');
            }
        };

        onMounted(() => {
            fetchCategories();
        });

        return {
            categories,
            isLoading,
            showModal,
            editingCategory,
            isSaving,
            form,
            openModal,
            closeModal,
            saveCategory,
            deleteCategory,
        };
    },
};
</script>

<style scoped>
.admin-page {
    max-width: 1200px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
}

.page-header h1 {
    font-size: 1.75rem;
    margin-bottom: 0.25rem;
}

.page-subtitle {
    color: var(--neutral-500);
}

.loading-container {
    display: flex;
    justify-content: center;
    padding: 4rem;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.25rem;
}

.category-card {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow);
    transition: all var(--transition-normal);
}

.category-card:hover {
    box-shadow: var(--shadow-lg);
}

.category-card.inactive {
    opacity: 0.6;
}

.category-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-100);
    border-radius: var(--radius-lg);
    font-size: 1.5rem;
    flex-shrink: 0;
}

.category-info {
    flex: 1;
    min-width: 0;
}

.category-info h3 {
    font-size: 1.0625rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: var(--neutral-900);
}

.category-info p {
    font-size: 0.875rem;
    color: var(--neutral-500);
    margin-bottom: 0.75rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.category-meta {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.item-count {
    font-size: 0.8125rem;
    color: var(--neutral-500);
}

.category-actions {
    display: flex;
    gap: 0.25rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}

.checkbox-label input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

@media (max-width: 600px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .categories-grid {
        grid-template-columns: 1fr;
    }
}

/* Modal Overlay & Popup Animations */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 1rem;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

.modal {
    background: white;
    border-radius: 1.5rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    max-width: 480px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    transform: scale(0.9) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modal-overlay.active .modal {
    transform: scale(1) translateY(0);
    opacity: 1;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f0f0f0;
}

.modal-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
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
    border-top: 1px solid #f0f0f0;
    background: #fafafa;
    border-radius: 0 0 1.5rem 1.5rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 1.5rem;
    box-shadow: 0 4px 24px -4px rgba(0,0,0,0.08);
}

.empty-state-icon {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    display: block;
}

.empty-state-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #666;
    margin-bottom: 0.5rem;
}

.empty-state-description {
    color: #999;
    margin-bottom: 1.5rem;
}
</style>
