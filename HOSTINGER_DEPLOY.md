# Hostinger Git Deployment Guide — West Bengal Bazar

This repository is pre-configured for **Hostinger Shared / Cloud Hosting Git Deployment** (zero Vite build dependency, root `.htaccess` + `index.php` forwarding to `/public`, automatic `.env` & `APP_KEY` setup, and automatic first-boot SQLite migration & seeding).

## 1. Hostinger hPanel Setup
1. Open **Hostinger hPanel → Websites → Manage → Advanced → PHP Configuration** and select **PHP 8.3** or **PHP 8.4** (enable `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `gd`).
2. Go to **Advanced → Git** (or **Deploy from GitHub**):
   - **Repository**: `https://github.com/mafiurislam/Westbangal-Bazer.git`
   - **Branch**: `main`
   - **Install Path**: leave empty (`public_html`) — root `.htaccess` automatically forwards all web traffic safely to `public/` and blocks `.env`, `database/`, `storage/`, and `vendor/`.
3. Click **Deploy**.

## 2. First-Time Composer Install (via Hostinger SSH / Web Terminal)
If Hostinger does not automatically run `composer install` during Git pull, open **Hostinger → Advanced → SSH Access** (or Web Terminal) inside `public_html` and run:

```bash
bash deploy.sh
```

Or manually:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --force
```

> **Note:** Even if you skip `key:generate` or `migrate`, `public/index.php` + `AppServiceProvider` will automatically create `.env`, generate a secure `APP_KEY`, create `database/database.sqlite`, and migrate + seed all 16 Day/Night markets on the first visit!

## 3. Admin Login
- **URL**: `https://your-domain.com/admin/login`
- **Email**: `admin@westbengalbazar.local`
- **Password**: `Admin@123` (change this in production or add a new admin user).
