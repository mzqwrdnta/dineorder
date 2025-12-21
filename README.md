# 🍽️ DineOrder - Smart Restaurant Ordering System

<div align="center">

![DineOrder Banner](public/images/banner.png)

**Sistem Pemesanan Restoran Modern berbasis Web dengan QR Code**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.4-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Node.js](https://img.shields.io/badge/Node.js-18+-339933?style=for-the-badge&logo=node.js&logoColor=white)](https://nodejs.org)
[![License](https://img.shields.io/badge/License-MIT-FFD93D.svg?style=for-the-badge)](LICENSE)

[🌟 Features](#-fitur-utama) • [🚀 Installation](#-panduan-instalasi) • [📡 API Docs](#-dokumentasi-api) • [📸 Screenshots](#-screenshots)

</div>

---

## 📖 Tentang DineOrder

DineOrder adalah sistem pemesanan restoran modern berbasis web yang memungkinkan pelanggan memesan langsung dari meja mereka menggunakan **QR Code**. Aplikasi ini dibangun dengan arsitektur **Full-Stack Modern** menggunakan Laravel 12 sebagai Backend API dan Vue.js 3 sebagai Frontend SPA (Single Page Application).

### 🎨 Design Theme: Memphis / Neo-Brutalist
Aplikasi menggunakan design system modern **Memphis / Neo-Brutalist** dengan karakteristik:
- Warna vibrant (Yellow, Coral, Cyan, Purple)
- Border hitam tebal (3px)
- Offset shadows yang playful
- Font bold dan expressive
- Layout yang clean dan modern

---

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Requirements](#-requirements)
- [Panduan Instalasi](#-panduan-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Panduan Penggunaan](#-panduan-penggunaan)
- [Dokumentasi API](#-dokumentasi-api)
- [Struktur Project](#-struktur-project)
- [Screenshots](#-screenshots)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🌟 Fitur Utama

### 👤 **Customer (Public Area)**
| Fitur | Deskripsi |
|-------|-----------|
| 📱 **Scan & Order** | Akses menu instan via QR Code atau nomor meja |
| 🍕 **Menu Digital** | Browsing menu dengan kategori, pencarian, dan filter |
| 🛒 **Smart Cart** | Manajemen keranjang dengan catatan khusus per item |
| 📍 **Real-time Tracking** | Pantau status pesanan (Diterima → Dimasak → Disajikan) |
| 💳 **Multi-Payment** | Dukungan berbagai metode pembayaran |
| 🚫 **No Login Required** | Pelanggan tidak perlu mendaftar untuk memesan |

### 🛡️ **Admin Dashboard**
| Fitur | Deskripsi |
|-------|-----------|
| 📊 **Dashboard Analytics** | Statistik penjualan harian, revenue, dan grafik |
| 📋 **Order Management** | Terima, konfirmasi, proses, dan selesaikan pesanan |
| 🍔 **Menu Management** | CRUD menu dengan upload foto dan pengaturan stok |
| 🪑 **Table Management** | Generate QR Code otomatis untuk setiap meja |
| 📑 **Category Management** | Kelola kategori menu dengan icon |
| ⚙️ **Settings** | Konfigurasi pajak, service charge, dan lainnya |

---

## 🛠️ Tech Stack

### Backend
| Package | Version | Description |
|---------|---------|-------------|
| **PHP** | ^8.2 | Server-side scripting language |
| **Laravel Framework** | ^12.0 | PHP web application framework |
| **Laravel Tinker** | ^2.10.1 | REPL for Laravel |
| **MySQL/MariaDB** | 8.0+ / 10.6+ | Relational database |

### Frontend
| Package | Version | Description |
|---------|---------|-------------|
| **Vue.js** | ^3.4.0 | Progressive JavaScript framework |
| **Vue Router** | ^4.2.0 | Official router for Vue.js |
| **Pinia** | ^2.1.0 | State management for Vue.js |
| **Axios** | ^1.6.0 | HTTP client |
| **QRCode** | ^1.5.3 | QR Code generator |

### Build Tools
| Package | Version | Description |
|---------|---------|-------------|
| **Vite** | ^5.4.0 | Next generation frontend build tool |
| **@vitejs/plugin-vue** | ^5.0.0 | Vite plugin for Vue.js |
| **laravel-vite-plugin** | ^1.0.0 | Laravel Vite integration |

### Development Dependencies
| Package | Version | Description |
|---------|---------|-------------|
| **FakerPHP** | ^1.23 | Fake data generator |
| **Laravel Pint** | ^1.24 | Code style fixer |
| **PHPUnit** | ^11.5.3 | Testing framework |
| **Mockery** | ^1.6 | Mock object framework |

---

## 💻 Requirements

Sebelum instalasi, pastikan sistem Anda memenuhi requirements berikut:

### Minimum Requirements

| Software | Version | Check Command |
|----------|---------|---------------|
| **PHP** | >= 8.2 | `php -v` |
| **Composer** | >= 2.0 | `composer -V` |
| **Node.js** | >= 18.0 | `node -v` |
| **NPM** | >= 9.0 | `npm -v` |
| **MySQL/MariaDB** | >= 8.0 / 10.6 | `mysql -V` |

### PHP Extensions Required
```bash
# Check installed extensions
php -m

# Required extensions:
- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- PDO_MySQL
- Tokenizer
- XML
```

### Recommended Development Environment
- **Laragon** (Windows) - Full stack development environment
- **Laravel Valet** (macOS) - Minimal development environment
- **Laravel Sail** (Docker) - Docker development environment

---

## 🚀 Panduan Instalasi

### Quick Install (Recommended)

```bash
# 1. Clone repository
git clone https://github.com/mzqwrdnta/dineorder.git
cd dineorder

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env file
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 5. Run migrations and seeders
php artisan migrate:fresh --seed
php artisan storage:link

# 6. Start development server
# Terminal 1:
php artisan serve

# Terminal 2:
npm run dev
```

### Detailed Installation Steps

#### Step 1: Clone Repository
```bash
git clone https://github.com/mzqwrdnta/dineorder.git
cd dineorder
```

#### Step 2: Install PHP Dependencies
```bash
composer install
```
Jika terjadi error memory, jalankan:
```bash
COMPOSER_MEMORY_LIMIT=-1 composer install
```

#### Step 3: Install Node.js Dependencies
```bash
npm install
```

#### Step 4: Environment Configuration
```bash
# Copy environment file
cp .env.example .env     # Linux/Mac
copy .env.example .env   # Windows

# Generate application key
php artisan key:generate
```

#### Step 5: Database Configuration

Edit file `.env` dan sesuaikan konfigurasi database:

```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dineorder
DB_USERNAME=root
DB_PASSWORD=your_password

# Optional: Menggunakan SQLite (tanpa MySQL)
# DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite
```

#### Step 6: Create Database
```sql
-- Login ke MySQL
mysql -u root -p

-- Create database
CREATE DATABASE dineorder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Exit
exit;
```

#### Step 7: Run Migrations & Seeders
```bash
# Create tables and seed sample data
php artisan migrate:fresh --seed

# Create storage symlink
php artisan storage:link
```

#### Step 8: Start Development Servers

Buka **2 terminal** terpisah:

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
# Server running at: http://127.0.0.1:8000
```

**Terminal 2 - Vite Dev Server:**
```bash
npm run dev
# Vite server running for hot-reload
```

#### Step 9: Access Application
- **Homepage**: http://localhost:8000
- **Customer Order**: http://localhost:8000/order/1
- **Admin Login**: http://localhost:8000/admin/login

---

## ⚙️ Konfigurasi

### Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `APP_NAME` | DineOrder | Nama aplikasi |
| `APP_ENV` | local | Environment (local/staging/production) |
| `APP_DEBUG` | true | Debug mode (false untuk production) |
| `APP_URL` | http://localhost:8000 | URL aplikasi |
| `DB_CONNECTION` | mysql | Driver database |
| `DB_HOST` | 127.0.0.1 | Host database |
| `DB_PORT` | 3306 | Port database |
| `DB_DATABASE` | dineorder | Nama database |
| `QUEUE_CONNECTION` | sync | Driver queue |
| `SESSION_DRIVER` | database | Driver session |

### Tax Configuration (Admin Panel)
Pengaturan pajak dapat dikonfigurasi melalui Admin Dashboard:
- **Pajak (PPN)**: Aktif/Non-aktif, persentase default 11%
- **Service Charge**: Aktif/Non-aktif, persentase default 5%

---

## 📱 Panduan Penggunaan

### Admin Login
```
URL     : http://localhost:8000/admin/login
Email   : admin@restoran.com
Password: password123
```

### Customer Order Flow
1. Buka URL dengan nomor meja: `http://localhost:8000/order/{nomor_meja}`
2. Browse menu dan tambahkan item ke keranjang
3. Klik keranjang untuk checkout
4. Masukkan nama dan nomor telepon
5. Submit pesanan
6. Pantau status pesanan di halaman tracking

### Admin Workflow
1. Login ke admin dashboard
2. Lihat pesanan masuk di menu "Pesanan"
3. Update status pesanan (Confirmed → Preparing → Ready → Completed)
4. Tandai pembayaran sebagai "Lunas"

---

## 📡 Dokumentasi API

**Base URL**: `http://localhost:8000/api`

### 🔓 Public Endpoints (Tanpa Autentikasi)

#### Categories

<details>
<summary><code>GET /public/categories</code> - Daftar Kategori</summary>

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Makanan Utama",
            "slug": "makanan-utama",
            "icon": "🍛",
            "is_active": true,
            "menu_items_count": 5
        }
    ]
}
```
</details>

#### Menu Items

<details>
<summary><code>GET /public/menu</code> - Daftar Menu</summary>

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| `category` | string | Filter by category slug |
| `search` | string | Search by name |
| `featured` | boolean | Filter featured items |

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Nasi Goreng Spesial",
            "slug": "nasi-goreng-spesial",
            "description": "Nasi goreng dengan telur dan ayam",
            "price": 25000,
            "final_price": 25000,
            "image_url": "http://localhost:8000/storage/menu/nasi-goreng.jpg",
            "is_available": true,
            "is_featured": true,
            "is_popular": false,
            "preparation_time": 15,
            "category": {
                "id": 1,
                "name": "Makanan Utama",
                "icon": "🍛"
            }
        }
    ]
}
```
</details>

#### Tables

<details>
<summary><code>GET /public/tables/{table_number}</code> - Info Meja</summary>

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "table_number": "1",
        "status": "available",
        "capacity": 4,
        "location": "Indoor"
    }
}
```
</details>

#### Orders

<details>
<summary><code>POST /public/orders</code> - Buat Pesanan Baru</summary>

**Request Body:**
```json
{
    "table_id": 1,
    "customer_name": "Budi Santoso",
    "customer_phone": "081234567890",
    "payment_method": "cash",
    "items": [
        {
            "menu_item_id": 1,
            "quantity": 2,
            "notes": "Pedas"
        },
        {
            "menu_item_id": 3,
            "quantity": 1,
            "notes": ""
        }
    ]
}
```

**Response:**
```json
{
    "success": true,
    "message": "Pesanan berhasil dibuat",
    "data": {
        "id": 1,
        "order_number": "ORD-ABC12345",
        "status": "pending",
        "subtotal": 75000,
        "tax": 8250,
        "service_charge": 3750,
        "total": 87000
    }
}
```
</details>

<details>
<summary><code>GET /public/orders/{order_number}/track</code> - Track Pesanan</summary>

**Response:**
```json
{
    "success": true,
    "data": {
        "order_number": "ORD-ABC12345",
        "status": "preparing",
        "status_label": "Sedang Dimasak",
        "table_number": "1",
        "items": [...],
        "total": 87000,
        "created_at": "2024-12-21T10:30:00Z",
        "timeline": [
            { "status": "pending", "label": "Pesanan Diterima", "time": "10:30" },
            { "status": "confirmed", "label": "Dikonfirmasi", "time": "10:32" },
            { "status": "preparing", "label": "Dimasak", "time": "10:35" }
        ]
    }
}
```
</details>

#### Tax Settings

<details>
<summary><code>GET /public/settings/tax</code> - Pengaturan Pajak</summary>

**Response:**
```json
{
    "success": true,
    "data": {
        "tax_enabled": true,
        "tax_rate": 11,
        "service_charge_enabled": true,
        "service_charge_rate": 5
    }
}
```
</details>

---

### 🔒 Admin Endpoints (Memerlukan Autentikasi)

#### Authentication

<details>
<summary><code>POST /auth/login</code> - Login Admin</summary>

**Request Body:**
```json
{
    "email": "admin@restoran.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login berhasil",
    "user": {
        "id": 1,
        "name": "Admin",
        "email": "admin@restoran.com"
    }
}
```
</details>

<details>
<summary><code>GET /auth/check</code> - Check Auth Status</summary>

**Response:**
```json
{
    "authenticated": true,
    "user": {
        "id": 1,
        "name": "Admin",
        "email": "admin@restoran.com"
    }
}
```
</details>

<details>
<summary><code>POST /auth/logout</code> - Logout</summary>

**Response:**
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```
</details>

#### Dashboard

<details>
<summary><code>GET /admin/dashboard</code> - Dashboard Statistics</summary>

**Response:**
```json
{
    "success": true,
    "data": {
        "today_revenue": 1250000,
        "today_orders": 25,
        "pending_orders": 3,
        "active_tables": 8,
        "recent_orders": [...],
        "popular_items": [...]
    }
}
```
</details>

#### Orders Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/admin/orders` | List semua pesanan |
| `GET` | `/admin/orders/{id}` | Detail pesanan |
| `PATCH` | `/admin/orders/{id}/status` | Update status pesanan |
| `PATCH` | `/admin/orders/{id}/payment` | Update status pembayaran |

#### Menu Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/admin/menu-items` | List menu |
| `POST` | `/admin/menu-items` | Tambah menu baru |
| `PUT` | `/admin/menu-items/{id}` | Update menu |
| `DELETE` | `/admin/menu-items/{id}` | Hapus menu |
| `PATCH` | `/admin/menu-items/{id}/toggle` | Toggle ketersediaan |

#### Categories Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/admin/categories` | List kategori |
| `POST` | `/admin/categories` | Tambah kategori |
| `PUT` | `/admin/categories/{id}` | Update kategori |
| `DELETE` | `/admin/categories/{id}` | Hapus kategori |

#### Tables Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/admin/tables` | List meja |
| `POST` | `/admin/tables` | Tambah meja |
| `POST` | `/admin/tables/bulk` | Bulk create meja |
| `PUT` | `/admin/tables/{id}` | Update meja |
| `PATCH` | `/admin/tables/{id}/status` | Update status meja |
| `DELETE` | `/admin/tables/{id}` | Hapus meja |

#### Settings

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/admin/settings/tax` | Get tax settings |
| `POST` | `/admin/settings/tax` | Update tax settings |

---

## 🗂️ Struktur Project

```
dineorder/
├── 📁 app/
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   └── 📁 Api/
│   │   │       ├── AuthController.php      # Authentication
│   │   │       ├── CategoryController.php  # Category CRUD
│   │   │       ├── DashboardController.php # Dashboard stats
│   │   │       ├── MenuController.php      # Menu CRUD
│   │   │       ├── OrderController.php     # Order management
│   │   │       ├── SettingController.php   # Settings management
│   │   │       └── TableController.php     # Table CRUD
│   │   └── 📁 Middleware/
│   │       └── AdminAuth.php               # Admin authentication
│   └── 📁 Models/
│       ├── Admin.php                       # Admin model
│       ├── Category.php                    # Category model
│       ├── MenuItem.php                    # Menu item model
│       ├── Order.php                       # Order model
│       ├── OrderItem.php                   # Order item model
│       ├── Setting.php                     # Settings model
│       └── Table.php                       # Table model
│
├── 📁 database/
│   ├── 📁 migrations/                      # Database migrations
│   └── 📁 seeders/
│       ├── AdminSeeder.php                 # Default admin user
│       ├── CategorySeeder.php              # Sample categories
│       ├── MenuSeeder.php                  # Sample menu items
│       ├── SettingSeeder.php               # Default settings
│       └── TableSeeder.php                 # Sample tables
│
├── 📁 resources/
│   ├── 📁 css/
│   │   └── app.css                         # Global styles (Memphis theme)
│   ├── 📁 js/
│   │   ├── 📁 components/
│   │   │   ├── CartDrawer.vue              # Cart sidebar
│   │   │   ├── ItemModal.vue               # Menu item detail modal
│   │   │   └── MenuCard.vue                # Menu item card
│   │   ├── 📁 layouts/
│   │   │   └── AdminLayout.vue             # Admin layout wrapper
│   │   ├── 📁 pages/
│   │   │   ├── Home.vue                    # Landing page
│   │   │   ├── OrderPage.vue               # Customer order page
│   │   │   ├── TrackOrder.vue              # Order tracking page
│   │   │   └── 📁 admin/
│   │   │       ├── Categories.vue          # Category management
│   │   │       ├── Dashboard.vue           # Admin dashboard
│   │   │       ├── Login.vue               # Admin login
│   │   │       ├── MenuItems.vue           # Menu management
│   │   │       ├── Orders.vue              # Order management
│   │   │       ├── Settings.vue            # Settings page
│   │   │       └── Tables.vue              # Table management
│   │   ├── 📁 stores/
│   │   │   └── cart.js                     # Pinia cart store
│   │   ├── app.js                          # Vue app entry point
│   │   └── App.vue                         # Root Vue component
│   └── 📁 views/
│       └── welcome.blade.php               # Laravel blade template
│
├── 📁 routes/
│   ├── api.php                             # API routes definition
│   └── web.php                             # Web routes definition
│
├── 📁 public/
│   └── 📁 storage/                         # Uploaded files (symlinked)
│
├── .env.example                            # Environment example
├── composer.json                           # PHP dependencies
├── package.json                            # Node.js dependencies
├── vite.config.js                          # Vite configuration
└── README.md                               # This file
```

---

## 📸 Screenshots

### 📱 Customer Interface (Mobile)

<div align="center">

![Mobile Order Page](public/images/mobile-order.png)

*Halaman pemesanan menu dengan Memphis design - vibrant colors, thick borders, playful aesthetic*

</div>

**Fitur yang terlihat:**
- Header dengan logo DineOrder
- Category pills dengan warna-warna vibrant
- Menu cards dengan Indonesian food items
- Add to cart buttons dengan coral color
- Cart FAB button di pojok kanan bawah

---

### 💻 Admin Dashboard

<div align="center">

![Admin Dashboard](public/images/admin-dashboard.png)

*Admin dashboard dengan statistik real-time dan Memphis theme*

</div>

**Fitur yang terlihat:**
- Sidebar dengan navigasi berwarna
- Statistics cards dengan offset shadows
- Revenue dan order count
- Recent orders list
- Charts dan analytics

---

## 🔧 Troubleshooting

### Common Issues

<details>
<summary>❌ Error: "SQLSTATE[HY000] [1045] Access denied"</summary>

**Solusi:** Periksa konfigurasi database di file `.env`:
```env
DB_USERNAME=root
DB_PASSWORD=your_correct_password
```
</details>

<details>
<summary>❌ Error: "Vite manifest not found"</summary>

**Solusi:** Jalankan build Vite:
```bash
npm run dev
# atau untuk production:
npm run build
```
</details>

<details>
<summary>❌ Error: "The Mix manifest does not exist"</summary>

**Solusi:** Project ini menggunakan Vite, bukan Mix. Jalankan:
```bash
npm run dev
```
</details>

<details>
<summary>❌ Error: "Storage link already exists"</summary>

**Solusi:** Hapus link lama dan buat ulang:
```bash
# Windows
rmdir public\storage
php artisan storage:link

# Linux/Mac
rm -rf public/storage
php artisan storage:link
```
</details>

---

## 🤝 Contributing

Kontribusi sangat diterima! Berikut cara berkontribusi:

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Code Style
- PHP: Gunakan [Laravel Pint](https://laravel.com/docs/pint) untuk formatting
- JavaScript/Vue: ESLint dengan Vue recommended rules
- CSS: BEM naming convention

---

## 📄 License

Project ini dilisensikan di bawah **MIT License** - lihat file [LICENSE](LICENSE) untuk detail.

```
MIT License

Copyright (c) 2024 DineOrder

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 👨‍💻 Author

**DineOrder Team**

- GitHub: [@mzqwrdnta](https://github.com/mzqwrdnta)

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Vue.js](https://vuejs.org) - The Progressive JavaScript Framework
- [Vite](https://vitejs.dev) - Next Generation Frontend Tooling
- [Pinia](https://pinia.vuejs.org) - The Vue Store
- Design inspiration from Memphis Design Movement & Neo-Brutalism

---

<div align="center">

Made with ❤️ by DineOrder Team

⭐ Star this repo if you find it helpful!

</div>
