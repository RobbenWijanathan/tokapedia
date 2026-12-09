# TokAPedia

Laravel 11 general e-commerce platform for electronics, clothing, home products and stationery. Includes Guest, Member and Admin navigation, authentication, catalogue search, cart reservations, checkout, receipts, history, profile editing and inventory management. Blade pages use local Bootstrap 5 CSS/JavaScript; no frontend build or CDN is required.

## Setup

Requires PHP 8.2+, Composer, PDO MySQL or PDO SQLite, Fileinfo and Mbstring.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

On PowerShell, use `Copy-Item .env.example .env` instead of `cp`. Preserve an existing `.env` and database when updating an installation.

For MySQL/XAMPP, start MySQL, create an empty `tokapedia` database, and set:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokapedia
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
APP_TIMEZONE=Asia/Jakarta
```

For SQLite, use `DB_CONNECTION=sqlite`, create an empty `database/database.sqlite` file, and remove `DB_DATABASE` or set it to that file's absolute path. On PowerShell: `New-Item -ItemType File database/database.sqlite`.

```sh
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open [localhost:8000](http://127.0.0.1:8000). `storage/app/public` and `storage/framework` must be writable. Uploads are stored in `storage/app/public/products` and served through `public/storage`. On Windows, run `storage:link` from a terminal permitted to create links. Seeded images live directly in `public/assets/products`.

Use `migrate` when upgrading an existing database. The completion migration retains existing records and backfills receipt product names. The catalogue migration updates only matching demo content, retaining stock, carts and purchase prices/quantities. Demo seeding skips a database that already contains store records; it never resets existing stock, profiles or purchases. Do not use `migrate:fresh` against an existing database.

## Demo accounts

| Role | Email | Username | Password |
| --- | --- | --- | --- |
| Admin | admin@tokapedia.test | admin.tokapedia | AdminPass123! |
| Member | member@tokapedia.test | raka.member | MemberPass123! |

A fresh database contains exactly five products, five categories, two accounts, two sample transactions with two details, and an empty cart. Sample stock represents currently available units after those historical purchases. The PDF has no prose requiring other record counts; the catalogue, category and history figures show five, five and two respectively. Laravel 11 follows the software requirements on PDF page 2.

## Use

- Guests browse Home, search by product name, inspect details, register or log in with an email/username.
- Members add items from Home or Detail, edit/delete cart rows, review Checkout and process a purchase. History and receipts are limited to the signed-in member. Profile changes do not change the role.
- Admins create/update products and images, manage category names, and edit their own profile. Admins do not purchase.

Cart operations reserve stock immediately. Adding deducts available stock, decreasing or deleting restores the difference, and checkout consumes the reservation without deducting stock again. Reservations remain until removal or checkout, including after logout. In product management, Stock means available units excluding existing cart reservations. All cart mutations lock the account and affected products; checkout locks products in ID order and writes the transaction, snapshot details and cart deletion atomically. SQLite serializes writes; MySQL uses row locks.

Prices and totals use integer rupiah. Receipts retain the name and price at purchase time. The checkout address belongs to that purchase and does not overwrite the profile. Custom IDs use a two-letter prefix and three digits: `AC001`, `PR001`, category/cart `CA001` in their separate tables, `TR001`, `TD001`. Transactional counters prevent reuse and duplicate allocation; the application reports an error when a table reaches 999.

## Verification

```sh
php artisan test
php vendor/laravel/pint/builds/pint --dirty --test
```

Tests force an isolated in-memory SQLite database through `phpunit.xml`; they never use the configured shop database. On a Windows sandbox that misreports file readability, run the same test command in a normal terminal. A direct alternative is `php vendor/phpunit/phpunit/phpunit`.

See [verification results](docs/VERIFICATION.md), [asset sources](docs/ASSETS.md), and the illustrated [Word guide](docs/TokAPedia-Project-Documentation.docx), also provided in [.doc format](docs/TokAPedia-Project-Documentation.doc). The [screenshot index](docs/SCREENSHOTS.md) maps 22 primary captures to the PDF in its exact order, including its duplicated Figure 9. Eight additional required empty/validation states are in `docs/screenshots/additional`. See the [requirement audit](docs/REQUIREMENTS.md). Temporary inspection files are excluded from Git and are not runtime dependencies.

To rebuild the guide from its saved screenshots, run `python scripts/build-documentation.py` with `python-docx` and Pillow installed.

For submission packaging, exclude `docs/work` and any ignored temporary asset source folder. The finished application uses only `public/assets` and uploaded files in `storage/app/public`.


## Reproduce screenshots

The application captures use Playwright and a separate SQLite database. The capture scripts refuse to modify the normal shop database. With Playwright available, create `docs/work/assignment-preview.sqlite`, run the fixture reset, and serve that database on port 8001. Set `DB_CONNECTION=sqlite`, `DB_DATABASE` to that file's absolute path, `DB_URL=` and `SESSION_DRIVER=file` in that preview terminal. Then run:

```sh
php scripts/capture-fixtures.php reset
php artisan serve --host=127.0.0.1 --port=8001
# In another terminal:
node scripts/capture-screenshots.cjs
```

Set `BROWSER_EXECUTABLE` when using an installed browser instead of Playwright's bundled Chromium. The capture script uses only the preview server on port 8001 and restores its demo data afterwards. The five normal demo products and two sample purchases remain in the configured shop database.
