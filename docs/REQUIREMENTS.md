# Assignment checklist

Coverage for O272-COMP6051-AP01-00.pdf. Laravel 11 follows page 2; page 3 lists a conflicting version.

## Pages and behavior

| Required page | PDF pages | Implementation and evidence |
| --- | --- | --- |
| Login | 3-4 | Email or username, incorrect-credential feedback, Home redirect. Captures 01-02. |
| Register | 4-5 | Required fields, unique email, password of at least eight characters, hashed Member account and automatic login. Captures 03-04. |
| Home | 5-8 | Product cards, four desktop columns, search/last search and role-specific navigation. Member Add to Cart adds one. Captures 05-07; appendix A1. |
| Search Product | 8-9 | Product-name search, required keyword, results and no-results feedback. Captures 08-09; appendix A4. |
| Product Detail | 9-10 | Product fields and description, Guest Login to Buy, Member quantity/Add to Cart, default quantity one and stock validation. Captures 10-12. |
| Cart | 10-11 | Member-owned rows, quantity Update, Delete, subtotals, total, Checkout and empty/invalid states. Captures 13-14; appendix A5. |
| Checkout | 11-12 | Summary, purchase-specific address, atomic transaction/details/cart removal and receipt redirect. Empty carts cannot check out. Capture 15. |
| Transaction Receipt | 12 | Owned transaction ID/date/total and saved item names/prices/quantities/subtotals; History/Home links. Capture 16. |
| Transaction History | 12-13 | Current member's purchases, receipt links and empty state. Capture 17; appendix A2. |
| Manage Product | 13 | Admin-only product table, Create/Update actions and empty state. Capture 18; appendix A3. |
| Create Product | 14 | Required product fields and image, validation, save feedback and management redirect. Capture 19; appendix A6. |
| Update Product | 14 | Prefilled values, validation, optional image replacement and save feedback. Capture 20. |
| Manage Category | 15 | Admin-only creation form on the left, editable category table on the right, required names and feedback. Capture 21; appendix A7. |
| Profile | 15-16 | Editable account fields, unique email, read-only role and validation feedback. Capture 22; appendix A8. |

Role checks protect direct requests. Members can access only their own carts and purchases. Logout uses a CSRF-protected POST and returns to Login.

## Data and assets

Six models cover accounts, categories, products, carts, transactions and transaction details. Use migrations/seeders or import `database/tokapedia.sql` for MySQL. Cart changes reserve or return stock; checkout keeps purchase-time names and prices without deducting stock twice.

All assets are local. The guide links the five product photos and Bootstrap license, and identifies the original TokAPedia artwork.

## Deliverables

- Laravel project, Composer lockfile, environment example, migrations/seeders and SQL export.
- Local assets and public upload storage.
- Root PDF guide and the assignment's required Word `.doc` documentation, including all pages, usage and asset links.
- 22 primary screenshots in assignment order, plus eight additional empty/validation states. Figure 9 occurs twice in the assignment, producing 22 examples despite the last caption being Figure 21.

## Student checks

Before submitting, confirm the deadline and course rules on originality, assistance, group conduct and methods taught in class.
