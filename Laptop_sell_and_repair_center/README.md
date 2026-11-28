# Northstar Laptop Co.

A Laravel 12 laptop shop and repair booking app with a responsive light theme, customer accounts, order checkout, repair tracking, and role-protected admin tools.

## Requirements

- PHP 8.2+
- Composer
- Node.js 20.19+ or 22.12+
- MySQL 8+ (SQLite is also supported for a quick local start)

## Set up locally

Run these commands from `Laptop_sell_and_repair_center`:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
```

Create a MySQL database named `laptop_sell_and_repair_center`, then set the connection values in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laptop_sell_and_repair_center
DB_USERNAME=root
DB_PASSWORD=your-local-password
```

Run the schema and sample data, then build the frontend:

```powershell
php artisan migrate --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. During frontend development, run `npm run dev` in a second terminal.

For a SQLite setup, set `DB_CONNECTION=sqlite` in `.env` and ensure `database/database.sqlite` exists before running migrations.

## Seeded accounts and sample catalog

`php artisan db:seed` adds laptop brands, categories, products, repair services, and a development administrator:

- Email: `admin@northstar.test`
- Password: `ChangeMe123!`

Change this password immediately and do not use the seeded credentials in a deployed environment. Customers can register from the storefront.

## Main features

- Product catalog with name/brand/processor search and brand, category, RAM, and price filters.
- Product detail pages and a customer cart with stock checks.
- Authenticated checkout, order history, shipping details, and admin order status updates.
- Repair service booking and customer-only repair reference tracking; admin status stages are pending, received, diagnosing, repairing, completed, and delivered.
- Customer profile/password management and role-protected admin routes.
- Admin product, category, brand, repair service, customer, order status, repair status, and contact-message management.
- CSRF-protected forms, request validation, password hashing, login throttling, and owner checks for customer cart and repair records.

## Validation

```powershell
php artisan test
npm run build
```
