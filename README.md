# Laravel CRUD API and Reports

A Laravel 13 project that provides a JSON CRUD API and database-backed report pages. The app runs through Docker for PHP/Nginx and connects to a local Laragon MySQL database.

## Features

- Transaction report page
- Invoice items page
- Top distributors page
- Linked report sections by database fields
- MySQL migrations and seed data
- Docker-based PHP/Nginx development environment
- Feature test coverage for the Product API

## Tech Stack

- Laravel 13
- PHP 8.4 in Docker
- MySQL through Laragon
- Nginx
- Composer
- PHPUnit

## Requirements

- Docker Desktop
- Laragon with MySQL running
- Composer only if you want to install packages outside Docker

The recommended setup is Docker because the included app image uses PHP 8.4. Running directly with `php artisan serve` requires local PHP 8.3 or newer.

## Database

Configure your local database values in `.env`. Do not commit real credentials.

```env
DB_CONNECTION=mysql
DB_HOST=your-database-host
DB_PORT=3306
DB_DATABASE=your-database-name
DB_USERNAME=your-database-user
DB_PASSWORD=your-database-password
```

Create the configured database before running migrations.

## Installation

Open the project folder:

```bash
cd laravel-crud-api
```

Copy the environment file if needed:

```bash
cp .env.example .env
```

Build the Docker app image:

```bash
docker compose build app
```

Install PHP packages:

```bash
docker compose run --rm --no-deps app composer install
```

Composer installs packages into the Docker `laravel_vendor` volume. This keeps Laravel fast on Windows because PHP reads `vendor/` from Linux storage instead of the Windows bind mount.

Generate the application key:

```bash
docker compose run --rm --no-deps app php artisan key:generate
```

Start the app:

```bash
docker compose up -d
```

Run migrations:

```bash
docker compose exec app php artisan migrate
```

Seed sample report data:

```bash
docker compose exec app php artisan db:seed
```

Clear cached config/views after changing `.env` or Blade files:

```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan view:clear
```

## Application URLs

Web pages:

```text
http://localhost:8080/transactions
http://localhost:8080/invoice-items
http://localhost:8080/distributors
```

Health check:

```text
http://localhost:8080/up
```

## Report Page Links

The report pages are separated but connected through database fields:

- Transaction invoice links to invoice items filtered by `invoice`
- Transaction `View Items` links to `/transactions/{transactionReport}/items`
- Invoice item `View Invoice` links back to transactions filtered by invoice
- Distributor `View` links to transactions filtered by distributor name

## Testing

Run the test suite:

```bash
docker compose exec app php artisan test
```

Run only the Product API test:

```bash
docker compose exec app php artisan test --filter=ProductApiTest
```

## Useful Docker Commands

Start containers:

```bash
docker compose up -d
```

Stop containers:

```bash
docker compose down
```

Check status:

```bash
docker compose ps
```

Open a shell inside the PHP container:

```bash
docker compose exec app bash
```

Run an Artisan command:

```bash
docker compose exec app php artisan route:list
```

## Project Structure

```text
laravel-crud-api/
+-- app/
|   +-- Http/
|   |   +-- Controllers/
|   |   |   +-- Controller.php
|   |   |   +-- ProductController.php
|   |   |   +-- ReportController.php
|   |   +-- Requests/
|   |       +-- StoreProductRequest.php
|   |       +-- UpdateProductRequest.php
|   +-- Models/
|       +-- Distributor.php
|       +-- Product.php
|       +-- TransactionItem.php
|       +-- TransactionReport.php
|       +-- User.php
+-- bootstrap/
|   +-- app.php
+-- config/
+-- database/
|   +-- migrations/
|   |   +-- 0001_01_01_000000_create_users_table.php
|   |   +-- 2026_08_06_000000_create_products_table.php
|   |   +-- 2026_08_06_010000_create_report_tables.php
|   +-- seeders/
|       +-- DatabaseSeeder.php
+-- docker/
|   +-- nginx/
|   |   +-- default.conf
|   +-- php/
|   |   +-- Dockerfile
|   |   +-- local.ini
|   +-- mysql/
|       +-- init/
+-- public/
|   +-- index.php
+-- resources/
|   +-- css/
|   +-- js/
|   +-- views/
|       +-- layouts/
|       |   +-- report.blade.php
|       +-- reports/
|           +-- distributors.blade.php
|           +-- invoice-items.blade.php
|           +-- transactions.blade.php
|           +-- partials/
|               +-- pagination.blade.php
+-- routes/
|   +-- api.php
|   +-- web.php
+-- tests/
|   +-- Feature/
|       +-- ProductApiTest.php
+-- compose.yaml
+-- composer.json
+-- composer.lock
+-- package.json
+-- phpunit.xml
+-- README.md
```

## Main Database Tables

```text
products
transaction_reports
transaction_items
distributors
users
cache
jobs
```

## Notes

- For Docker-to-host database access, use the host name supported by your local Docker setup.
- Composer dependencies are mounted in the `laravel_vendor` Docker volume for faster page refreshes on Windows.
- The Docker MySQL service is optional and placed behind the `docker-db` profile.
- Session and cache storage are file-based to avoid requiring extra database tables in an existing Laragon database.
- If you change `.env`, run `php artisan config:clear` inside the container.
