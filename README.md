# TokAPedia

Laravel 11 e-commerce application with Guest, Member and Admin access. It includes product search, cart reservations, checkout, receipts, purchase history, profile editing and inventory management. Blade pages use local Bootstrap 5 assets; no frontend build is needed.

## Setup

Requires PHP 8.2+, Composer, Fileinfo, Mbstring and PDO MySQL or PDO SQLite.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

On PowerShell, use `Copy-Item .env.example .env`. Keep an existing `.env` when updating an installation.

For MySQL/XAMPP, start MySQL, create an empty `tokapedia` database and configure `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokapedia
DB_USERNAME=root
DB_PASSWORD=
```

For SQLite, set `DB_CONNECTION=sqlite`, create `database/database.sqlite` and remove `DB_DATABASE` or set it to the file's absolute path.

```sh
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open [localhost:8000](http://127.0.0.1:8000). On Windows, `storage:link` needs a terminal permitted to create links. Keep `storage` and `bootstrap/cache` writable. Uploaded images are stored in `storage/app/public/products`; demo images are in `public/assets/products`.

If Windows marks the runtime folders as read-only, remove that attribute from `storage` and its subfolders and from `bootstrap/cache`.

Alternatively, import [database/tokapedia.sql](database/tokapedia.sql) into a new MySQL database instead of running migration and seeding. The export includes the schema and demo data, with empty session/cache tables. Then run `storage:link` and `serve` as above.

Use `php artisan migrate` for an existing database. Migrations preserve store records, and seeders skip a populated shop. Do not use `migrate:fresh` on an existing database.

## Demo accounts

| Role | Email | Username | Password |
| --- | --- | --- | --- |
| Admin | admin@tokapedia.test | admin.tokapedia | AdminPass123! |
| Member | member@tokapedia.test | raka.member | MemberPass123! |

A fresh database contains five products, five categories, two accounts, two sample transactions and an empty cart.

## Use

- Guests browse and search products, open details, register or log in with an email or username.
- Members manage their cart, check out and view their own receipts and history. Profile edits cannot change their role.
- Admins create and update products, replace images, manage categories and edit their own profile.

Cart operations reserve stock immediately. Reducing or deleting a cart row returns stock; checkout completes the reservation without deducting it again. Reservations remain after logout. Admin stock shows available units excluding reservations.

The server calculates whole-rupiah totals and saves each purchase atomically. Receipts retain purchase-time product names and prices. The checkout address applies only to that purchase. IDs use two letters and three digits, with counters preventing duplicates and reuse.

## Verification

```sh
php artisan test
php vendor/laravel/pint/builds/pint --test app config database routes tests bootstrap/app.php bootstrap/providers.php
```

Tests use an isolated in-memory SQLite database configured in `phpunit.xml`, leaving the shop database untouched. The suite covers authentication, permissions, validation, stock, checkout, receipts, uploads and migration preservation.

## Documentation

- [Final PDF guide](TokAPedia-Project-Documentation.pdf)
- [Word documentation required by the assignment](docs/TokAPedia-Project-Documentation.doc)
- [Screenshot index](docs/SCREENSHOTS.md): 22 captures in PDF order, plus eight additional states
- [Assignment checklist](docs/REQUIREMENTS.md)

The guide includes all 14 pages, usage instructions and asset reference links. Laravel 11 follows the assignment's software table on page 2, which conflicts with the version mentioned on page 3. Students must confirm the submission deadline, originality, permitted assistance and methods taught in class.
