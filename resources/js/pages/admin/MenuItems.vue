<template>
    <div class="admin-page">
        <div class="page-header">
            <div>
                <h1>Menu Items</h1>
                <p class="page-subtitle">Kelola menu makanan dan minuman</p>
            </div>
            <button class="btn btn-primary" @click="openModal()">
                <span>+</span> Tambah Menu
            </button>
        </div>

        <!-- Filters -->
        <div class="filters-bar">
            <select v-model="filterCategory" class="form-input form-select">
                <option value="">Semua Kategori</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.icon }} {{ cat.name }}
                </option>
            </select>
            <input 
                type="text" 
                v-model="searchQuery"
                class="form-input search-input"
                placeholder="Cari menu..."
            >
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="loading-container">
            <div class="spinner"></div>
        </div>

        <!-- Menu Grid -->
        <div v-else class="menu-items-grid">
            <div 
                v-for="item in filteredItems" 
                :key="item.id"
                class="menu-item-card"
                :class="{ inactive: !item.is_available }"
            >
                <div class="item-image">
                    <img v-if="item.image_url" :src="item.image_url" :alt="item.name">
                    <div v-else class="image-placeholder">{{ item.category?.icon || '🍴' }}</div>
                    <div class="item-badges">
                        <span v-if="item.is_featured" class="badge badge-primary">⭐ Andalan</span>
                        <span v-if="item.is_popular" class="badge badge-warning">🔥 Populer</span>
                    </div>
                </div>
                <div class="item-content">
                    <div class="item-category">{{ item.category?.name }}</div>
                    <h4 class="item-name">{{ item.name }}</h4>
                    <p class="item-description">{{ item.description }}</p>
                    <div class="item-price">
                        <span class="price">{{ formatPrice(item.final_price) }}</span>
                        <span v-if="item.has_discount" class="original">{{ formatPrice(item.price) }}</span>
                    </div>
                    <div class="item-footer">
                        <button 
                            class="btn btn-sm"
                            :class="item.is_available ? 'btn-success' : 'btn-outline'"
                            @click="toggleAvailability(item)"
                        >
                            {{ item.is_available ? '✓ Tersedia' : '✕ Habis' }}
                        </button>
                        <div class="item-actions">
                            <button class="btn btn-ghost btn-sm" @click="openModal(item)">✏️</button>
                            <button class="btn btn-ghost btn-sm" @click="deleteItem(item)">🗑️</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!isLoading && filteredItems.length === 0" class="empty-state">
            <div class="empty-state-icon">🍔</div>
            <h3 class="empty-state-title">Belum ada menu</h3>
            <button class="btn btn-primary" @click="openModal()">Tambah Menu</button>
        </div>

        <!-- Modal -->
        <div class="modal-overlay" :class="{ active: showModal }" @click.self="closeModal">
            <div class="modal menu-modal">
                <div class="modal-header">
                    <h3>{{ editingItem ? 'Edit Menu' : 'Tambah Menu' }}</h3>
                    <button class="btn btn-icon btn-ghost btn-sm" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kategori *</label>
                            <select v-model="form.category_id" class="form-input form-select">
                                <option value="">Pilih Kategori</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                    {{ cat.icon }} {{ cat.name }}
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Menu *</label>
                            <input 
                                type="text" 
                                v-model="form.name"
                                class="form-input"
                                placeholder="Nama menu"
                            >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea 
                            v-model="form.description"
                            class="form-input form-textarea"
                            placeholder="Deskripsi menu..."
                            rows="2"
                        ></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Harga *</label>
                            <input 
                                type="number" 
                                v-model.number="form.price"
                                class="form-input"
                                placeholder="0"
                                min="0"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Harga Diskon</label>
                            <input 
                                type="number" 
                                v-model.number="form.discount_price"
                                class="form-input"
                                placeholder="Kosongkan jika tidak ada"
                                min="0"
                            >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto Menu</label>
                        <input 
                            type="file" 
                            @change="handleImageUpload"
                            accept="image/*"
                            class="form-input"
                        >
                        <div v-if="imagePreview" class="image-preview">
                            <img :src="imagePreview" alt="Preview">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Waktu Persiapan (menit)</label>
                        <input 
                            type="number" 
                            v-model.number="form.preparation_time"
                            class="form-input"
                            placeholder="15"
                            min="0"
                        >
                    </div>
                    <div class="form-checkboxes">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="form.is_available">
                            <span>Tersedia</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="form.is_featured">
                            <span>Menu Andalan</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="form.is_popular">
                            <span>Menu Populer</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="closeModal">Batal</button>
                    <button 
                        class="btn btn-primary" 
                        @click="saveItem"
                        :disabled="!isFormValid || isSaving"
                    >
                        {{ isSaving ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted, inject } from 'vue';
import axios from 'axios';

export default {
    name: 'AdminMenuItems',
    setup() {
        const showToast = inject('showToast');
        
        const menuItems = ref([]);
        const categories = ref([]);
        const isLoading = ref(true);
        const showModal = ref(false);
        const editingItem = ref(null);
        const isSaving = ref(false);
        const filterCategory = ref('');
        const searchQuery = ref('');
        const imageFile = ref(null);
        const imagePreview = ref(null);

        const form = ref({
            category_id: '',
            name: '',
            description: '',
            price: 0,
            discount_price: null,
            preparation_time: 15,
            is_available: true,
            is_featured: false,
            is_popular: false,
        });

        const filteredItems = computed(() => {
            let items = menuItems.value;
            
            if (filterCategory.value) {
                items = items.filter(item => item.category_id === filterCategory.value);
            }
            
            if (searchQuery.value) {
                const query = searchQuery.value.toLowerCase();
                items = items.filter(item => 
                    item.name.toLowerCase().includes(query) ||
                    (item.description && item.description.toLowerCase().includes(query))
                );
            }
            
            return items;
        });

        const isFormValid = computed(() => {
            return form.value.category_id && form.value.name && form.value.price > 0;
        });

        const formatPrice = (price) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(price);
        };

        const fetchData = async () => {
            try {
                const [menuRes, catRes] = await Promise.all([
                    axios.get('/api/admin/menu-items'),
                    axios.get('/api/admin/categories'),
                ]);
                
                if (menuRes.data.success) {
                    menuItems.value = menuRes.data.data;
                }
                if (catRes.data.success) {
                    categories.value = catRes.data.data;
                }
            } catch (error) {
                showToast('Gagal memuat data', 'error');
            } finally {
                isLoading.value = false;
            }
        };

        const openModal = (item = null) => {
            editingItem.value = item;
            imagePreview.value = null;
            imageFile.value = null;
            
            if (item) {
                form.value = {
                    category_id: item.category_id,
                    name: item.name,
                    description: item.description || '',
                    price: item.price,
                    discount_price: item.discount_price,
                    preparation_time: item.preparation_time || 15,
                    is_available: item.is_available,
                    is_featured: item.is_featured,
                    is_popular: item.is_popular,
                };
                if (item.image_url) {
                    imagePreview.value = item.image_url;
                }
            } else {
                form.value = {
                    category_id: '',
                    name: '',
                    description: '',
                    price: 0,
                    discount_price: null,
                    preparation_time: 15,
                    is_available: true,
                    is_featured: false,
                    is_popular: false,
                };
            }
            showModal.value = true;
        };

        const closeModal = () => {
            showModal.value = false;
            editingItem.value = null;
        };

        const handleImageUpload = (event) => {
            const file = event.target.files[0];
            if (file) {
                imageFile.value = file;
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.value = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        };

        const saveItem = async () => {
            if (!isFormValid.value) return;

            isSaving.value = true;
            try {
                const formData = new FormData();
                Object.keys(form.value).forEach(key => {
                    if (form.value[key] !== null && form.value[key] !== '') {
                        formData.append(key, form.value[key]);
                    }
                });
                
                if (imageFile.value) {
                    formData.append('image', imageFile.value);
                }

                if (editingItem.value) {
                    formData.append('_method', 'PUT');
                    await axios.post(`/api/admin/menu-items/${editingItem.value.id}`, formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });
                    showToast('Menu berhasil diperbarui', 'success');
                } else {
                    await axios.post('/api/admin/menu-items', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });
                    showToast('Menu berhasil ditambahkan', 'success');
                }
                closeModal();
                fetchData();
            } catch (error) {
                showToast(error.response?.data?.message || 'Gagal menyimpan menu', 'error');
            } finally {
                isSaving.value = false;
            }
        };

        const toggleAvailability = async (item) => {
            try {
                await axios.patch(`/api/admin/menu-items/${item.id}/toggle-availability`);
                item.is_available = !item.is_available;
                showToast(item.is_available ? 'Menu tersedia' : 'Menu tidak tersedia', 'success');
            } catch (error) {
                showToast('Gagal mengubah status', 'error');
            }
        };

        const deleteItem = async (item) => {
            if (!confirm(`Yakin ingin menghapus "${item.name}"?`)) return;

            try {
                await axios.delete(`/api/admin/menu-items/${item.id}`);
                showToast('Menu berhasil dihapus', 'success');
                fetchData();
            } catch (error) {
                showToast('Gagal menghapus menu', 'error');
            }
        };

        onMounted(() => {
            fetchData();
        });

        return {
            menuItems,
            categories,
            isLoading,
            showModal,
            editingItem,
            isSaving,
            filterCategory,
            searchQuery,
            form,
            imagePreview,
            filteredItems,
            isFormValid,
            formatPrice,
            openModal,
            closeModal,
            handleImageUpload,
            saveItem,
            toggleAvailability,
            deleteItem,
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

.filters-bar {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.filters-bar .form-select {
    width: 200px;
}

.filters-bar .search-input {
    flex: 1;
    max-width: 300px;
}

.loading-container {
    display: flex;
    justify-content: center;
    padding: 4rem;
}

.menu-items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.25rem;
}

.menu-item-card {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: all var(--transition-normal);
}

.menu-item-card:hover {
    box-shadow: var(--shadow-lg);
}

.menu-item-card.inactive {
    opacity: 0.6;
}

.item-image {
    position: relative;
    height: 160px;
    overflow: hidden;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary-100), var(--secondary-100));
    font-size: 3rem;
}

.item-badges {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    display: flex;
    gap: 0.5rem;
}

.item-content {
    padding: 1rem;
}

.item-category {
    font-size: 0.75rem;
    color: var(--neutral-500);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.25rem;
}

.item-name {
    font-size: 1.0625rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.item-description {
    font-size: 0.8125rem;
    color: var(--neutral-500);
    margin-bottom: 0.75rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.item-price {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.item-price .price {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--primary-600);
}

.item-price .original {
    font-size: 0.875rem;
    color: var(--neutral-400);
    text-decoration: line-through;
}

.item-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.item-actions {
    display: flex;
    gap: 0.25rem;
}

.menu-modal {
    max-width: 550px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-checkboxes {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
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
}

.image-preview {
    margin-top: 0.75rem;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.image-preview img {
    max-height: 150px;
    object-fit: cover;
}

@media (max-width: 600px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .filters-bar {
        flex-direction: column;
    }
    
    .filters-bar .form-select,
    .filters-bar .search-input {
        width: 100%;
        max-width: none;
    }
    
    .menu-items-grid {
        grid-template-columns: 1fr;
    }
    
    .form-row {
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
    margin-bottom: 1rem;
}
</style>
