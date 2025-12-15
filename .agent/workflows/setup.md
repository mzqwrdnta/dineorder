---
description: How to setup the DineOrder application for the first time
---

# Initial Setup for DineOrder

// turbo-all

## 1. Install PHP dependencies
```bash
composer install
```

## 2. Copy environment file
```bash
copy .env.example .env
```

## 3. Generate application key
```bash
php artisan key:generate
```

## 4. Configure database in .env file
Edit the `.env` file and configure your database:

For SQLite (default):
```
DB_CONNECTION=sqlite
```

For MySQL/MariaDB:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dineorder
DB_USERNAME=root
DB_PASSWORD=
```

## 5. Run database migrations with seed data
```bash
php artisan migrate --seed
```

## 6. Create storage symlink
```bash
php artisan storage:link
```

## 7. Install NPM dependencies
```bash
npm install
```

## 8. Build frontend assets (or run dev server)
```bash
npm run build
```

## 9. The application is ready!
You can now run it with:
```bash
php artisan serve
```

Access at: http://localhost:8000
