Inventory System Notes
======================

This repository now includes a minimal inventory system (products, stock in/out, and reports).

Quick setup:

1. Configure your `.env` database connection.
2. Install dependencies (PowerShell):

```powershell
composer install
```

3. Run migrations and seeders:

```powershell
php artisan migrate
php artisan db:seed
```

4. Serve the application:

```powershell
php artisan serve
```

Seeded users:

- Admin: `admin@example.com` / `password`
- Kasir: `kasir@example.com` / `password`

Notes:

- Migrations added: `products`, `stock_movements`, and `add_role_to_users`.
- Controllers: `ProductController`, `StockMovementController`, `ReportController`, `AuthController`.
- Views under `resources/views` include basic pages for login, products, stock, and reports.
- If you want to require specific roles for routes, register `\App\Http\Middleware\RoleMiddleware` in `app/Http/Kernel.php`.
