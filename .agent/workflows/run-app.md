---
description: How to run the DineOrder application
---

# Running DineOrder Application

// turbo-all

## Prerequisites
Make sure you have already run:
- `composer install`
- `npm install`
- Database migration (`php artisan migrate --seed`)

## Steps to Run

1. Start Laravel backend server
```bash
php artisan serve
```

2. In a new terminal, start Vite development server
```bash
npm run dev
```

3. Access the application:
   - **Homepage**: http://localhost:8000
   - **Admin Panel**: http://localhost:8000/admin
   - **Order Page (Table 1)**: http://localhost:8000/order/1

## For Production Build

1. Build frontend assets
```bash
npm run build
```

2. Start production server (or use Apache/Nginx)
```bash
php artisan serve
```
