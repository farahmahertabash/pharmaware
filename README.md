
# Pharmacy WMS — Laravel Dashboard (Starter Project)

A ready-to-run starter for **Pharmacy Warehouse Management System** with multiple dashboards based on roles:
- **super-admin** (Main warehouse manager)
- **branch-manager**
- **branch-employee**

It includes: database schema (migrations), seeders (roles, demo users & branches, sample data), controllers, routes, and Blade views with a dynamic sidebar.

> **Tested with Laravel 11** on PHP 8.2+. Uses Breeze (auth) and Spatie Permission (roles).

---

## Quick Start (Windows/XAMPP or Linux)
> No code edits needed — just run the commands below.

1) **Create a MySQL database** named `pharm_wms` (utf8mb4).

2) **Unzip** this folder to somewhere like `C:/xampp/htdocs/pharm-wms-starter` (Windows) or `~/pharm-wms-starter` (Linux).

3) In a terminal inside the project folder, run:

```bash
# Install PHP dependencies
composer install

# Install Breeze (auth scaffolding)
composer require laravel/breeze --dev
php artisan breeze:install blade

# Install Spatie Permission
composer require spatie/laravel-permission

# Build assets (Breeze)
npm install
npm run build
```

4) Copy `.env.example` to `.env`, adjust DB if needed (defaults are for XAMPP), then:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

5) **Log in with:**

- Super Admin (Main Manager): `admin@demo.test` / `password`
- Branch Manager (Rafah): `rafah.manager@demo.test` / `password`
- Branch Employee (Rafah): `rafah.staff@demo.test` / `password`
- Branch Manager (Khan Younis): `kh.manager@demo.test` / `password`
- Branch Employee (Khan Younis): `kh.staff@demo.test` / `password`

> You will see different sidebar items automatically based on the logged-in role.

---

## What’s Included
- **Models:** Branch, Manufacturer, Product, ProductBatch, BranchProductStock, Order, OrderItem, Sale, SaleItem, Attendance, EmployeeProfile, Payroll
- **Migrations:** All tables above + Spatie role tables
- **Seeders:** RolesAndAdminSeeder (roles + users + branches), DemoDataSeeder (products & stock), DatabaseSeeder
- **Controllers:** DashboardController, ProductController, OrderController, SaleController, AttendanceController
- **Routes:** `routes/web.php` with role middleware
- **Blade:** `resources/views/layouts/app.blade.php` + `partials/sidebar.blade.php` and basic pages for dashboard, products, orders, sales, attendance

---

## Notes
- **Stock per-branch** is tracked in `branch_product_stocks`, with batch tracking and expiry dates in `product_batches`.
- Branch orders flow: Branch Manager creates **Order** → Super Admin approves (**status**: pending/approved/rejected/fulfilled).
- A small **Dispenser / POS** is included via `SaleController` to create a sale and decrement stock.
- Attendance allows **employee self check-in**, while managers can view their branch.

---

## Troubleshooting
- If you see a class not found for Spatie, ensure `composer require spatie/laravel-permission` completed successfully.
- If Breeze pages don't show, ensure `php artisan breeze:install blade` then `npm run build` were executed.
- If you change DB credentials, re-run: `php artisan migrate:fresh --seed` (this resets data).

Enjoy! 🚀
