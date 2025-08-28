# Finance & Accounting Mini Project (Feature Pack for Laravel 10)

This zip contains **feature files only** (controllers, models, migrations, seeders, views, JS) to meet the test requirements.
Drop these into a fresh **Laravel 10** project root, then run the commands below.

## Requirements
- PHP 8.2+
- MySQL 5.7+/8+
- Laravel 10.x

## Install (on a fresh Laravel 10 project)
```bash
composer create-project laravel/laravel laravel10-finance
cd laravel10-finance

# Copy ALL files from this zip into the project root (merge folders).
cp .env.example .env
php artisan key:generate

# Configure DB connection in .env
php artisan migrate --seed

# Serve
php artisan serve
```

## What you get
- REST API (JSON) for: Chart of Accounts, Journals (+lines), Invoices, Payments, Closing Periods
- Frontend pages (Bootstrap 3 + jQuery + DataTables) doing CRUD via AJAX (no full reload)
- Trial Balance endpoint + CSV export (openable in Excel)
- Seeders with dummy data based on the spec

## URLs
- Pages:
  - `/finance/coa`
  - `/finance/journals`
  - `/finance/invoices`
  - `/finance/payments`
  - `/finance/trial-balance`
- APIs (prefix `/api`):
  - `/api/chart-of-accounts`
  - `/api/journals`
  - `/api/journals/{id}`
  - `/api/invoices`
  - `/api/payments`
  - `/api/closing-periods`
  - `/api/trial-balance?from=YYYY-MM-DD&to=YYYY-MM-DD`
  - `/api/trial-balance/export?from=YYYY-MM-DD&to=YYYY-MM-DD` (CSV)

## Notes
- This pack doesn’t include vendor/ or composer.json. Use it on a new Laravel 10 project.
- DataTables & Bootstrap are loaded via CDN in the Blade files.
