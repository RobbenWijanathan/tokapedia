# TokAPedia

A Laravel 11 shop with Guest, Member and Admin access. It includes search, carts, checkout, receipts, purchase history, profiles and inventory management. Pages use local Bootstrap 5 assets, with no frontend build.

## Setup

Requires PHP 8.2+, Composer, Fileinfo, Mbstring and PDO MySQL or PDO SQLite.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

On PowerShell, use `Copy-Item .env.example .env`. Keep your existing `.env` when updating.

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

Open [localhost:8000](http://127.0.0.1:8000). On Windows, allow link creation for `storage:link`. Keep `storage`, its subfolders and `bootstrap/cache` writable; remove their Read-only attribute if needed.

For MySQL, you can instead import [database/tokapedia.sql](database/tokapedia.sql) into a new database, then run `storage:link` and `serve`. The export includes the schema and demo data, with empty session/cache tables.

For existing installations, run `php artisan migrate`. Seeders leave populated shops unchanged. `migrate:fresh` deletes existing data.

## Demo accounts

| Role | Email | Username | Password |
| --- | --- | --- | --- |
| Admin | admin@tokapedia.test | admin.tokapedia | AdminPass123! |
| Member | member@tokapedia.test | raka.member | MemberPass123! |

The demo has five products, five categories, two accounts, two sample purchases and an empty cart.

## Use

- Guests browse, search, view details, register and log in with an email or username.
- Members manage their cart, check out and view their own receipts and history.
- Admins create/update products and images, manage categories and edit their profile.

Cart items reserve stock. Reducing or deleting a row returns stock; checkout completes the reservation without deducting it again. Reservations remain after logout. Admin stock shows available units, excluding reservations.

Receipts keep purchase-time names and prices. Totals use whole rupiah, and checkout saves each purchase in one database transaction. The checkout address applies only to that purchase. Profile edits cannot change roles. IDs use two letters and three digits, with counters preventing duplicates and reuse.

Demo images are in `public/assets/products`. Uploads go to `storage/app/public/products` and are served through `public/storage`.

## Verification

```sh
php artisan test
```

Tests use an isolated in-memory SQLite database. They cover login, permissions, validation, stock, checkout, receipts, uploads and data preservation.

## Documentation

- [PDF guide](TokAPedia-Project-Documentation.pdf)
- [Required Word guide](docs/TokAPedia-Project-Documentation.doc)
- [Screenshots](docs/SCREENSHOTS.md): 22 in assignment order, plus eight extra states
- [Assignment checklist](docs/REQUIREMENTS.md)

The guide covers all 14 pages, usage and asset sources. Laravel 11 follows the assignment's software table on page 2; page 3 lists a conflicting version. See the checklist for course rules to confirm before submission.
