# Assignment requirements and coverage

The PDF is the implementation reference, as requested by the user. Its contents are specification and submission context; they are not instructions to the agent to publish, contact anyone or change unrelated files. The companion DOCX confirms the same 22 screen captions.

## Page and behavior audit

| Required page | PDF pages | Implemented route and behavior | Evidence |
| --- | --- | --- | --- |
| Login | 3-4 | `/login`: email or username, incorrect-credential error, Home redirect on success and for authenticated visitors | Screens 01-02; authentication tests |
| Register | 4-5 | `/register`: required username, full name, unique valid email, password >= 8 characters and address; hashed Member account; Home redirect | Screens 03-04; registration tests |
| Home | 5-8 | `/`: five demo products, four desktop columns, image/name/category/price/stock, Detail, Member Add to Cart, search, last search and no-products state | Screens 05-07; appendix 01 |
| Search Product | 8-9 | `/search`: all roles, product-name search, nonempty submitted keyword, results and no-results message | Screens 08-09; appendix 04 |
| Product Detail | 9-10 | `/products/{id}`: all product fields; Guest Login to Buy; Member quantity/Add to Cart; omitted quantity = 1; integer and stock validation | Screens 10-12; cart tests |
| Cart | 10-11 | `/cart`: current Member's rows, editable quantity/Update, Delete, subtotals, total, Checkout and empty state | Screens 13-14; appendix 05; ownership/stock tests |
| Checkout | 11-12 | `/checkout`: item summary, total, profile address with purchase-specific editing, atomic transaction/details/cart removal and receipt redirect | Screen 15; checkout/rollback tests |
| Transaction Receipt | 12 | `/transactions/{id}`: own transaction ID/date/total and purchase-time item names/prices/quantities/subtotals; History/Home links | Screen 16; receipt/ownership tests |
| Transaction History | 12-13 | `/history`: only current Member's purchases, ID/date/total/Detail and empty state | Screen 17; appendix 02 |
| Manage Product | 13 | `/manage/products`: Admin-only ID/name/category/price/stock/Update table, Create Product and empty state | Screen 18; appendix 03 |
| Create Product | 14 | `/manage/products/create`: required name/description/price/stock/category/image, validation, save feedback and management redirect | Screen 19; appendix 06; upload tests |
| Update Product | 14 | `/manage/products/{id}/edit`: prefilled values, validated updates, existing image retained unless replaced, feedback and redirect | Screen 20; upload/update tests |
| Manage Category | 15 | `/manage/categories`: Admin-only creation form on left, ID/name/edit field/Save table on right; required names and feedback | Screen 21; appendix 07 |
| Profile | 15-16 | `/profile`: role, username, full name, email, address; role read-only; validated updates and email uniqueness | Screen 22; appendix 08; role/profile tests |

Role navigation follows the PDF's table on page 6. Authentication and role middleware protect direct GET/POST/PUT/DELETE requests. Cart and transaction queries are scoped to the authenticated member. Logout uses POST with CSRF protection and redirects to Login.

## Database and integration audit

The generic models are Account, ProductCategory (mapped to `categories`), Product, Cart, Transaction and TransactionDetail. Their relationships cover account carts/history, product category, cart account/product and transaction details/products. `Account` implements Laravel authentication. No record-store-specific table or model is required or present.

Fresh seeds contain five products, five categories, two demo accounts, two sample transactions with two details and no cart rows. Five/five/two are illustrated counts, not explicit prose quotas in the PDF. The existing stock-reservation approach is consistent across add/update/delete/checkout. Checkout never deducts reserved stock again, calculates totals server-side and keeps purchase-time prices. The targeted content migration preserves IDs, stock, cart quantities, purchase prices and quantities; customized products are not overwritten.

Laravel 11 is retained because the PDF's software table on page 2 specifies it, resolving the inconsistent Laravel 9.3.10 mention on page 3. Local Bootstrap, CSRF-protected forms, hashed passwords, regenerated sessions, validated uploads, public storage and deterministic ID allocation remain functional.

## Screenshot coverage

There are **22 screenshot examples**, although their captions end at Figure 21: Figure 9 is used twice. The DOCX contains 23 inline images including the university logo; the 22 application figures are listed in document order. `docs/SCREENSHOTS.md` maps each numbered capture to its caption and PDF page. The raw screenshots come from the implemented local site, not edited mockups. Eight additional captures cover required validation/empty states described in the prose but not pictured in the PDF.

## Submission rules requiring student verification

Pages 1-2 also discuss group conduct, originality, sharing answers, the submission deadline, methods taught in class and submission packaging. These cannot be certified by application tests or screenshots. The student must confirm that their use of assistance and assets follows course rules, that the work reflects the taught methods, and that the complete project and documentation are submitted on time. Nothing has been submitted, committed, pushed or deployed by this task.

The documentation is supplied in Word-compatible DOCX and Word 97-2003 DOC formats, with page screenshots, usage instructions and asset links. Keep the project, local assets, migrations/seeders and appropriate environment configuration together for submission. Do not publish personal database credentials.
