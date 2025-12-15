# 🍽️ DineOrder - Smart Restaurant Ordering System

DineOrder adalah sistem pemesanan restoran modern berbasis web yang memungkinkan pelanggan memesan langsung dari meja mereka menggunakan QR Code. Aplikasi ini dibangun dengan **Laravel 11** (Backend) dan **Vue.js 3** (Frontend SPA).

![DineOrder Banner](https://via.placeholder.com/1200x500.png?text=DineOrder+Preview)

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Prasyarat Sistem](#-prasyarat-sistem)
- [Panduan Instalasi](#-panduan-instalasi)
- [Panduan Penggunaan](#-panduan-penggunaan)
- [Dokumentasi API](#-dokumentasi-api)
- [Struktur Project](#-struktur-project)

---

## 🌟 Fitur Utama

### 👤 Customer (Public)
- **Scan & Order**: Akses menu instan via QR Code atau nomor meja.
- **Menu Digital**: Browsing menu dengan kategori, pencarian, dan filter.
- **Real-time Tracking**: Pantau status pesanan (Diterima -> Dimasak -> Disajikan).
- **Keranjang Belanja**: Manajemen item pesanan dengan catatan khusus (misal: "Pedas", "Tanpa Es").
- **Tanpa Login**: Pelanggan tidak perlu mendaftar untuk memesan.

### 🛡️ Admin (Dashboard)
- **Manajemen Pesanan**: Terima, konfirmasi, proses, dan selesaikan pesanan.
- **Manajemen Menu**: Tambah/Edit/Hapus makanan, upload foto, atur stok & ketersediaan.
- **Manajemen Meja**: Generate QR Code otomatis untuk setiap meja.
- **Laporan Penjualan**: Dashboard statistik harian (Revenue, Total Pesanan, dll).
- **Kitchen View**: Tampilan khusus untuk dapur melihat pesanan aktif.

---

## 🛠️ Teknologi

- **Backend Framework**: Laravel 11
- **Frontend Framework**: Vue 3 (Composition API)
- **State Management**: Pinia
- **Routing**: Vue Router
- **HTTP Client**: Axios
- **Database**: MySQL / MariaDB / SQLite
- **Build Tool**: Vite
- **Styling**: Custom CSS (Modern Glassmorphism Design)

---

## 💻 Prasyarat Sistem

Sebelum memulai, pastikan komputer Anda telah terinstall:

1. **PHP** >= 8.2
2. **Composer** (PHP Dependency Manager)
3. **Node.js** >= 18 & **NPM**
4. **Database Server** (MySQL/MariaDB) atau SQLite

---

## 🚀 Panduan Instalasi

Ikuti langkah-langkah ini untuk menjalankan aplikasi di komputer lokal Anda:

### 1. Clone Repository
```bash
git clone https://github.com/username/dineorder.git
cd dineorder
```

### 2. Install Backend Dependencies
```bash
composer install
```

### 3. Setup Environment
Copy file `.env.example` ke `.env`:
```bash
cp .env.example .env
# Windows: copy .env.example .env
```

Buka file `.env` dan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dineorder
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate App Key & Storage Link
```bash
php artisan key:generate
php artisan storage:link
```

### 5. Setup Database
Jalankan migrasi dan seeder untuk membuat tabel dan data dummy contoh:
```bash
php artisan migrate:fresh --seed
```
> **Note:** Perintah ini akan membuat user admin default dan menu sampel.

### 6. Install Frontend Dependencies
```bash
npm install
```

### 7. Jalankan Aplikasi
Anda perlu menjalankan **dua terminal** terpisah:

**Terminal 1 (Laravel Server):**
```bash
php artisan serve
```

**Terminal 2 (Vite Server - untuk compile frontend):**
```bash
npm run dev
```

Aplikasi siap diakses di: `http://localhost:8000`

---

## 📱 Panduan Penggunaan

### Login Admin
- **URL**: `http://localhost:8000/admin/login`
- **Email**: `admin@restoran.com`
- **Password**: `password123`

### Simulasi Customer
- **URL**: `http://localhost:8000/order/1` (Angka 1 adalah nomor meja)
- Atau masuk ke Homepage dan masukkan nomor meja secara manual.

---

## 📡 Dokumentasi API

Jika Anda ingin menggunakan API backend DineOrder untuk aplikasi lain (misal: Mobile App Android/iOS), berikut adalah panduannya.

**Base URL**: `http://localhost:8000/api`

### 🔓 Public Endpoints (Customer)
Akses endpoint ini tanpa perlu login (Authentication token).

#### 1. Get Categories
Mendapatkan daftar kategori menu yang aktif.
- **Endpoint**: `GET /public/categories`
- **Response**:
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Makanan Utama",
            "slug": "makanan-utama",
            "icon": "🍛"
        }
    ]
}
```

#### 2. Get Menu Items
Mendapatkan daftar menu.
- **Endpoint**: `GET /public/menu`
- **Query Params**:
  - `category`: Filter by category slug (opsional)
  - `search`: Cari nama menu (opsional)
- **Response**:
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Nasi Goreng Spesial",
            "price": 25000,
            "image_url": "http://...",
            "is_available": true
        }
    ]
}
```

#### 3. Get Table Info
Cek status meja sebelum memesan.
- **Endpoint**: `GET /public/tables/{nomor_meja}`
- **Response**:
```json
{
    "success": true,
    "data": {
        "id": 1,
        "table_number": "1",
        "status": "available"
    }
}
```

#### 4. Create Order (Checkout)
Mengirim pesanan baru.
- **Endpoint**: `POST /public/orders`
- **Body (JSON)**:
```json
{
    "table_id": 1,
    "customer_name": "Budi",
    "customer_phone": "08123456789",
    "items": [
        {
            "menu_item_id": 1,
            "quantity": 2,
            "notes": "Pedas"
        }
    ]
}
```

#### 5. Track Order
Memantau status pesanan.
- **Endpoint**: `GET /public/orders/{nomor_order}/track`

---

### 🔒 Admin Endpoints (Protected)
Endpoint ini memerlukan **Authentication**. Aplikasi ini menggunakan Laravel Session/Sanctum cookie-based auth untuk SPA.

**Cara Login (via API):**

1. **Login**
   - **Endpoint**: `POST /auth/login`
   - **Body**: `{ "email": "admin@restoran.com", "password": "password123" }`

2. **Check Auth**
   - **Endpoint**: `GET /auth/check`
   - **Response**: `{ "authenticated": true, "user": { ... } }`

3. **Logout**
   - **Endpoint**: `POST /auth/logout`

**Manajemen Data (CRUD):**

- **Orders**: `GET /admin/orders` (List pesanan)
- **Update Status**: `PATCH /admin/orders/{id}/status` (Body: `{ "status": "confirmed" }`)
- **Menu**: `GET /admin/menu-items`, `POST /admin/menu-items`
- **Tables**: `GET /admin/tables`, `POST /admin/tables`
- **Dashboard**: `GET /admin/dashboard` (Statistik)

---

## 🗂️ Struktur Project

```
├── app/
│   ├── Http/Controllers/Api/   # Logika bisnis API
│   ├── Models/                 # Model database (Eloquent)
│   └── Middleware/             # Security (AdminAuth)
├── database/
│   ├── migrations/             # Struktur tabel database
│   └── seeders/                # Data awal (Admin & Menu)
├── resources/
│   ├── js/
│   │   ├── pages/              # Halaman Vue (Admin & Customer)
│   │   ├── components/         # Komponen UI reusable
│   │   └── stores/             # State Management (Pinia)
│   └── css/                    # Custom CSS
├── routes/
│   ├── api.php                 # Definisi route API
│   └── web.php                 # Definisi route Web
└── public/                     # Aset publik (Images)
```

---

## 🔒 Security Note

- **CSRF Protection**: Native Laravel CSRF protection (dinonaktifkan khusus untuk route login API untuk kemudahan integrasi client-side).
- **Admin Middleware**: Route admin dilindungi middleware custom yang mengecek valid session.

## License

[MIT](https://choosealicense.com/licenses/mit/)
