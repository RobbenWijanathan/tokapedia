# Verification results

Verified on 9 December 2026 with PHP 8.2.12, Laravel 11, SQLite, MySQL/MariaDB 10.4.32 and headless Microsoft Edge (Chromium). The source PDF and companion DOCX were read as reference material. The DOCX has 22 application captions plus the university logo image; its duplicated Figure 9 explains why the final caption is Figure 21.

## Branding and catalogue

The runtime interface uses the TokAPedia shopping-bag logo, green styling and five general retail products: headphones, a hoodie, a keyboard, a desk lamp and notebooks. Product photographs, footer logo and favicon are local. The former themed product images, footer slogan and decorative CSS are absent from the public assets and rendered pages. The generic database schema and models were retained.

The normal database was backed up before applying the targeted migration. A before/after comparison confirmed that product IDs and stock, cart IDs/owners/product IDs/quantities, and transaction detail IDs/product IDs/prices/quantities were unchanged. The known demo names, images, category labels and usernames were updated. The existing two sample purchases remain; customized products are protected by exact old-content checks. Normal database credentials were retained; APP_NAME was set to TokAPedia.

## Feature suite

**26 tests and 325 assertions passed on each of SQLite and a separate MySQL database.** The suite covers:

- Email/username login, credential errors, hashed Member registration, required fields, unique email, password length, authenticated redirects and logout.
- Role navigation and direct GET/POST/PUT/DELETE authorization, cart ownership and receipt/history ownership.
- Product-name search, last search, blank search rejection, results and no-results states.
- Default cart quantity, merging, update/delete, integer/stock validation and reservation release.
- Checkout validation, empty carts, server-calculated totals, purchase-time name/price snapshots, purchase-specific address changes and repeated submission protection.
- Atomic rollback when detail allocation fails, leaving cart and reservation values intact.
- Product/category management, required fields, upload validation, image retention/replacement and old-upload cleanup.
- Profile updates, unique email, role immutability, deterministic seed counts, reseeding protection and ID exhaustion.
- The rebranding migration's preservation of stock/purchases/custom entries and the general catalogue/footer assets.

## Migrations and integration

Fresh migration/seeding, full rollback, and migration/seeding again passed with all eight migrations on both SQLite and the separate MySQL verification database. The normal shop database received only the forward content migration; it was never reset. Local storage is linked through public/storage. Laravel Pint, Composer validation and Blade compilation passed.

The stock controllers were retained. Earlier independent-process MariaDB checks showed one successful reservation and one stock rejection when two members competed for the final unit, and four distinct IDs during concurrent category creation. The current suite also verifies competing members and atomic rollback.

## Browser and screenshots

The browser capture run passed with **22 primary screenshots in PDF order**, covering all 14 required pages, plus **eight additional required validation/empty states**. Each capture checks for the TokAPedia footer, broken images and old branding. The run recorded zero JavaScript errors, failed requests or external runtime asset requests.

Actual form interactions covered incorrect login, registration validation/success, Member/Admin login, search, detail quantity errors, cart add/update/delete, checkout, receipt/history, product creation/update/upload delivery, category validation and profile editing/validation. A POST without a CSRF token returned 419. A Member's direct admin request returned 403. Empty checkout redirected to Cart. Desktop cards aligned in four columns, and the mobile navigation opened at 390px with no page overflow. Browser validation was bypassed only in test interactions intended to prove server validation.

The source/sequence mapping is in SCREENSHOTS.md; the full page and behavior audit is in REQUIREMENTS.md. The screenshot fixtures use only docs/work/assignment-preview.sqlite and restore its demo data afterwards. The normal database retains five products, five categories, two demo accounts and two historical transactions.

## Documentation and limits

The revised Word guide contains the 22 primary screenshots in PDF order and eight additional states, with usage instructions and asset source links. DOCX and Word 97-2003 DOC formats are provided. Both versions contain 33 pages; every rendered page was visually inspected. Their extracted text matches page for page. Caption encoding was corrected during review.

The normal MySQL-backed application was checked again after restarting with APP_NAME=TokAPedia: both updated demo usernames signed in successfully, Home contained five products, History retained two sample purchases, the receipt used the updated general product name, and category management displayed five categories. No purchases were created in the normal database during verification.

The PDF's rules about group conduct, originality, permitted assistance, taught methods and submission timing require student confirmation and cannot be certified from the website. Chrome itself was not used for automated verification; the tested browser was Chromium-based Edge. No source PDF or DOCX was modified. No commit, push, deployment or submission was performed.

The pre-existing local XAMPP instance previously logged InnoDB recovery warnings. No repair or destructive operation was performed on other existing databases; the separate fresh MySQL verification and the normal TokAPedia checks passed.
