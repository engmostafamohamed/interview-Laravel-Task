# Laravel CRUD API and Reports

A Laravel 13 project that provides a JSON CRUD API and database-backed report pages. The app runs through Docker for PHP/Nginx and connects to a local Laragon MySQL database.

## Features

- Product CRUD REST API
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

The project is configured to connect from Docker to Laragon MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3306
DB_DATABASE=nxm_assessment
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in Laragon/MySQL before running migrations:

```sql
CREATE DATABASE nxm_assessment;
```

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

API endpoints:

```text
GET     http://localhost:8080/api/products
POST    http://localhost:8080/api/products
GET     http://localhost:8080/api/products/{id}
PUT     http://localhost:8080/api/products/{id}
PATCH   http://localhost:8080/api/products/{id}
DELETE  http://localhost:8080/api/products/{id}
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

## Example API Request

Create a product:

```bash
curl -X POST http://localhost:8080/api/products \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Phone",
    "description": "Android phone",
    "price": 250,
    "stock": 10,
    "is_active": true
  }'
```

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

- The app container connects to Laragon using `host.docker.internal`.
- Composer dependencies are mounted in the `laravel_vendor` Docker volume for faster page refreshes on Windows.
- The Docker MySQL service is optional and placed behind the `docker-db` profile.
- Session and cache storage are file-based to avoid requiring extra database tables in an existing Laragon database.
- If you change `.env`, run `php artisan config:clear` inside the container.
