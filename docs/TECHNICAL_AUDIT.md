# Floofers — Technical Audit

| | |
|---|---|
| **Audit date** | 31 December 2026 |
| **Code audited** | Working tree on `main` (HEAD `306207b` **plus uncommitted changes**: 25 modified files and several untracked ones) |
| **Method** | Source and configuration review, read-only schema inspection, the existing test suite on an in-memory database, temporary isolated probe tests, `composer audit` and `npm audit` |
| **Not done** | No manual testing during the original audit (the remediation checked the gallery in a browser), no load testing, performance timing, penetration testing or production-server review |
| **Remediation update** | 31 December 2026: D1, D2, D3, D4 and D6 resolved. Original findings are kept in Section 11. Changes are **not committed** |

**How to read the evidence labels**

- **Tested**: reproduced by an automated test (existing suite or a temporary audit probe).
- **Code**: read directly in source or configuration, but not executed.
- **Inferred**: a reasoned consequence that has not been demonstrated.

---

## 1. Executive Overview

### Purpose
Floofers is a server-rendered online shop for dog grooming colour products (shampoo, stain gel, glitter gel), with customer accounts, a session-based shopping crate, checkout that records orders and reduces stock, and an administration panel for catalogue, inventory and order management.

**There is no payment processing.** Checkout creates a `pending` order without taking money.

### Headline results

| Measure | Result |
|---|---|
| Test suite | At audit: 19 tests, 124 assertions, all passed. **After remediation: 27 tests, 181 assertions, all passed** |
| Application routes | 36 (19 of them named `admin.*`) |
| Eloquent models / migrations | 8 / 18 |
| Composer advisories | 80 across 14 packages (13 high, 53 medium, 14 low) |
| npm advisories | 2 packages (vite: critical, ws: high) |
| Defects | 8 found at audit: **5 resolved, 3 open**; 1 further low-priority defect (D9) found during remediation |

### Technology stack

| Layer | Technology | Installed version |
|---|---|---|
| Language | PHP | 8.5.12 (audit machine) |
| Framework | Laravel | 13.40.0 |
| Database | SQLite (configured locally) | via `pdo_sqlite` |
| Templates | Blade | Laravel 13.40.0 |
| CSS | Tailwind CSS | 4.3.4 |
| JavaScript | Alpine.js / Swiper | 3.17.5 / 14.4.0 |
| Icons | Font Awesome Free / Blade Lucide Icons | 7.3.1 / 2.0.39 |
| Build | Vite / laravel-vite-plugin | 8.3.5 / 3.2.1 |
| Testing | PHPUnit | 12.5.43 |

### Development architecture
A single Laravel monolith. Controllers return Blade views; there is no separate API or single-page front end. Vite compiles one CSS and one JavaScript entry point. Local development uses SQLite, database-backed sessions, cache and queue, and a `log` mail driver.

### Key capabilities
Catalogue browsing with category and colour filters; product pages with colour variants; crate with stock checks; authenticated checkout; order history; admin dashboard, order dispatch and cancellation with stock return; product and variant management; archive, soft delete and (demo only) nightly restoration.

---

## 2. Technical Architecture

### Architecture diagram

```mermaid
flowchart LR
    B[Browser<br/>Blade HTML + Alpine.js] -->|HTTP| I[public/index.php]
    I --> A[bootstrap/app.php]
    A --> M[web middleware<br/>session, CSRF, bindings<br/>auth / guest / throttle]
    M --> R[routes/web.php]
    R --> C[Controllers]
    C --> E[Eloquent models]
    E --> D[(SQLite)]
    C --> V[Blade views + components]
    V --> B
    C --> F[(public disk<br/>uploads)]
    S[Scheduler] --> K[catalogue:restore-deleted] --> E
```

### MVC implementation
- **Models** (`app/Models/`): `User`, `Address`, `Product`, `ProductType`, `ProductVariant`, `Colour`, `Order`, `OrderItem`.
- **Views** (`resources/views/`): page templates, two layouts and anonymous Blade components.
- **Controllers** (`app/Http/Controllers/`):

| Controller | Responsibility |
|---|---|
| `ProductController` | Shop listing and product page |
| `CrateController` | Add, view, update, remove crate lines |
| `CheckoutController` | Checkout form, order placement, confirmation |
| `AccountController` | Customer account and order history |
| `AuthController` | Register, log in, log out |
| `AdminController` | Dashboard, orders, inventory, products, variants (about 715 lines) |

There are no Form Request classes, policies, gates, custom middleware or service classes.

### Directory structure

```
app/Console/Commands/   RestoreDeletedCatalogue
app/Http/Controllers/   7 files (6 concrete controllers + base)
app/Models/             8 models
bootstrap/              app.php (routing, middleware, exceptions), providers.php
config/                 framework config plus demo.php
database/               18 migrations, 5 seeders, 1 factory, local SQLite file
resources/css, js/      app.css (brand theme), app.js (Alpine, Swiper)
resources/views/        layouts, components, shop, crate, checkout, account, auth, admin
routes/                 web.php, console.php
tests/                  Feature and Unit
```

### Request lifecycle
1. `public/index.php` loads Composer and the application from `bootstrap/app.php`.
2. The default `web` middleware group starts the session, verifies CSRF tokens on state-changing requests and resolves route-model bindings.
3. Route middleware applies `guest`, `auth` or `throttle:6,1`.
4. The controller validates input inline, uses Eloquent and returns a view or redirect.
5. Exceptions render as JSON only for `api/*` or JSON-expecting requests. A health route is registered at `/up`.

### Routes, controllers and templates
- Public: `/`, `/shop`, `/shop/{product:slug}`, `/crate` (GET, POST, PATCH, DELETE), `/how-it-works`.
- Guest only: `/register`, `/login`.
- Authenticated: `/account`, `/checkout`, `/checkout/confirmation/{order}`, `/logout`.
- Admin: `/admin/...`, inside the `auth` group, with an `is_admin` check in each controller method.

Crate update and remove routes use `withTrashed()` so a deleted variant can still be removed from a crate.

---

## 3. Database Architecture

### Engine
SQLite is the configured local engine (`config/database.php`, `.env`). `PRAGMA integrity_check` returned `ok` and `foreign_key_check` returned no violations. No other engine has been tested.

### Entity relationships

```mermaid
erDiagram
    users ||--o{ addresses : has
    users ||--o{ orders : places
    addresses ||--o{ orders : "delivered to"
    orders ||--o{ order_items : contains
    product_types ||--o{ products : classifies
    products ||--o{ product_variants : offers
    colours |o--o{ product_variants : colours
    product_variants ||--o{ order_items : "sold as"
```

### Tables and keys

| Table | Primary key | Foreign keys (on delete) | Unique / notable |
|---|---|---|---|
| `users` | `id` | — | `email` unique; `is_admin` default false |
| `addresses` | `id` | `user_id` → users (cascade) | |
| `product_types` | `id` | — | `type_name` unique; `amount`, `unit` |
| `products` | `id` | `product_type_id` → product_types (restrict) | `slug` unique, nullable; `is_active`; `deleted_at`; `product_description` NOT NULL |
| `colours` | `id` | — | `colour_name` unique; `colour` hex |
| `product_variants` | `id` | `product_id` → products (restrict); `colour_id` → colours (restrict, nullable) | `sku` unique; (`product_id`,`colour_id`) unique; `is_active`; `deleted_at` |
| `orders` | `id` | `user_id` → users (restrict); `address_id` → addresses (restrict) | `order_status` default `pending`; `stock_deducted` default false |
| `order_items` | `id` | `order_id` → orders (restrict); `product_variant_id` → product_variants (restrict) | name snapshots; `unit_price` |

Framework tables: `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`, `migrations`.

### Constraints and data integrity
- Restrictive foreign keys protect order history from hard deletion.
- `order_items` stores `product_name`, `variant_name` and `unit_price` at the time of sale.
- **Not enforced by the database:** non-negative stock or price, and permitted `order_status` values. These rely on application code.
- **Code:** a Standard (no colour) variant has `colour_id` NULL, and SQL unique indexes do not treat NULLs as equal; "one Standard variant per product" is an application rule only.
- **Code:** the SQLite schema has no indexes on `orders.user_id`, `orders.address_id`, `order_items.order_id`, `order_items.product_variant_id`, `addresses.user_id` or `products.product_type_id`.

### Eloquent implementation
Relationships are declared on the models (`hasMany`, `belongsTo`). `Product` and `ProductVariant` use `SoftDeletes`. `OrderItem::productVariant()` includes trashed rows. `Product::booted()` generates a unique slug on create, counting trashed rows; the slug does not change on rename. `User` uses `#[Fillable]` and `#[Hidden]` attributes and casts `password` as `hashed`. `is_admin`, `is_active` and `deleted_at` are not mass assignable.

### Archive and soft-deletion lifecycle

```mermaid
stateDiagram-v2
    [*] --> Active
    Active --> Archived : archive (is_active = false)
    Archived --> Active : restore
    Archived --> Deleted : delete (deleted_at set)
    Deleted --> Archived : nightly restore, demo only
```

- Only archived records can be deleted; a conditional update returns HTTP 409 otherwise (**Tested**).
- Deleting a product does not change its variants; they are hidden because the parent is hidden (**Tested**).
- Rows, stock values, SKUs, colours and slugs remain reserved (**Tested**).
- Outside the demo command there is no interface to restore a deleted record.

---

## 4. Application Functionality

### Customer-facing

| Feature | Behaviour | Source |
|---|---|---|
| Home | Hero, selling points, featured categories, glitter banner, gallery carousel with photo lightbox | `home.blade.php`, `components/` |
| Shop | Lists active **variants** of active products, 12 per page, filter by category and colour | `ProductController::index` |
| Product page | Colour swatches, live stock and quantity, colour-matched recommendations; 404 if archived or no active variants | `ProductController::show`, `products/show.blade.php` |
| How it works | Static guide | `pages/how-it-works.blade.php` |
| Crate | Add, change quantity, remove; prunes unavailable lines | `CrateController` |
| Checkout | UK delivery address, order summary, place order | `CheckoutController` |
| Confirmation | Visible only to the order's owner | `CheckoutController::confirmation` |
| Account | Name, email, order count and history (summary cards only, not linked to order detail) | `AccountController` |

### Administration

| Feature | Behaviour |
|---|---|
| Dashboard | Order count, value of non-cancelled orders (includes unpaid `pending`), active products, low-stock variants (< 5), five latest orders |
| Orders | Paginated list (10), status filter, detail page, dispatch or cancel a pending order |
| Inventory | Every non-deleted product with total stock and status |
| Products | Create (optionally with a new category), edit, archive, restore, delete |
| Variants | Create (existing, new or no colour), edit SKU, price, stock and image, archive, restore, delete |

### CRUD operations

| Entity | Create | Read | Update | Delete |
|---|---|---|---|---|
| Product | Admin | Public/Admin | Admin | Soft delete (archived only) |
| Variant | Admin | Public/Admin | Admin | Soft delete (archived only) |
| Category | Inline with new product | Yes | No | No |
| Colour | Inline with variant | Yes | No | No |
| Order | Customer checkout | Owner/Admin | Status only | No |
| User | Registration | Own account | No | No |
| Address | At checkout | Admin order page | No | No |

### Product and variant management
Validation is inline in `AdminController`. Images are limited to JPG, PNG or WebP up to 2 MB and stored on the `public` disk. Failed database writes remove the new upload. Replacing a variant image removes the old uploaded file; replacing a product image does not. **Code:** uploaded product images are stored but no view displays them. A product description is required when creating or editing (changed by the D3 fix).

### Crate and checkout
The crate is a session array of `variant_id → quantity` (1–99). Adding and updating check current stock. Checkout prices are read from the database, never from the browser, and are totalled in pence.

### Order and inventory management
Order statuses are `pending`, `dispatched` and `cancelled`. Only pending orders can change. Stock can be edited through the variant form. A `PATCH /admin/inventory/{variant}` route also exists, but no view submits to it.

### Authentication and accounts
Session authentication through the `web` guard. Registration requires a unique email and a confirmed password of at least 8 characters. Login is limited to 6 attempts per minute. Administrators are redirected to `/admin`. There is no password reset, email verification or profile editing.

### Scheduled restoration
`catalogue:restore-deleted` returns soft-deleted products and variants to the **archived** state. It runs daily at 00:00 Europe/London and only when `APP_ENV=demo` **and** `DEMO_AUTO_RESTORE=true` (**Tested**).

---

## 5. Frontend Implementation

### Blade templating
`layouts/app.blade.php` (shop) and `layouts/admin.blade.php` (admin, `noindex`).

### Reusable components
`header`, `footer`, `admin-header`, `floofers-button`, `product-card`, `confirm-status-modal`, `confirm-delete-modal`, `featured-products`, `floofers-gallery`, `glitter-banner`, `usp`.

The image-URL rule (`variants/` prefix → `Storage::url`, otherwise `asset`) is repeated in several templates instead of living on the model.

### Tailwind CSS
Tailwind 4 with a CSS `@theme` in `resources/css/app.css`:

| Token | Value |
|---|---|
| `floofers-pink` | `#f80088` |
| `floofers-blue` | `#02c2ee` |
| `floofers-dark` | `#020201` |
| `floofers-cream` | `#fff9f5` |
| `floofers-surface` | `#f7f5f5` |
| `img-bg` | `#FEFDFD` |

Fonts: Inter and Kalam from Google Fonts. `vite.config.js` also builds Instrument Sans font files that the layouts do not load.

### Alpine.js
Used for the gallery lightbox, the hide-on-scroll header and mobile menus, variant selection and quantity, shop filters, form field toggles, password visibility and confirmation modals.

### Responsive layouts
Mobile-first utilities at `sm`, `md`, `lg` and `xl`. Navigation collapses below `lg`; inventory and order lists switch between cards and tables. **Code only:** layouts were not visually tested in this audit.

### Accessibility considerations

**Present:** `lang` attribute, labelled form fields, `aria-label` on icon buttons and colour swatches, `aria-expanded` on menu toggles, `role="status"` / `role="alert"` on most messages, `aria-live` quantity, `role="dialog"` with `aria-modal`, Escape to close modals, some reduced-motion handling.

**Gaps (Code):**
- Modals do not move or trap focus.
- No skip-to-content link.
- Brand pink on white has a contrast ratio of 3.93:1 (below the 4.5:1 WCAG AA figure for normal-size text) and is used for small links. Brand blue on white is 2.11:1.
- The gallery "Enlarge" buttons did nothing at audit (D4, resolved). The lightbox closes by button, backdrop or Escape and returns focus, but does not trap focus.

No assistive-technology testing was performed.

---

## 6. Security

### Authentication and authorisation
- **Tested:** all 19 `admin.*` routes return 403 to a signed-in customer and redirect guests to login.
- **Tested:** a customer cannot view another customer's order confirmation.
- **Tested:** posting `is_admin=1` at registration does not create an administrator.
- Authorisation is repeated in each admin method. A new method that omits the line would be exposed (risk, not a current defect).

### Password hashing
The `hashed` cast on `User` hashes with the framework default (bcrypt unless configured otherwise). **Tested:** the stored value differs from the submitted password.

### CSRF protection
Laravel's `web` middleware applies it, and the reviewed state-changing forms include `@csrf`.

### Input validation
Every write endpoint that accepts input validates it server-side. Uploads are restricted by type and size. Gaps: `price` in `storeVariant` has no maximum or decimal-place rule; `postcode` and `phone` have no format rule.

### Database query protection
Eloquent and the query builder bind parameters. The only raw SQL is two constant `orderByRaw` colour sequences. No unescaped `{!! !!}` output exists in application views.

### Session management
Database driver, 120-minute lifetime, `HttpOnly` and `SameSite=Lax` defaults. The ID is regenerated on login and registration; logout invalidates the session and rotates the token. Session encryption is off and `SESSION_SECURE_COOKIE` is unset locally.

### Dependency security findings
Run on 31 December 2026 against the lock files.

| Package | Installed | Scope | Advisories | High |
|---|---|---|---|---|
| laravel/framework | 13.40.0 | production | 27 | 1 |
| symfony/http-foundation | 8.1.11 | production | 8 | 3 |
| symfony/http-kernel | 8.1.11 | production | 8 | 2 |
| guzzlehttp/guzzle | 8.3.1 | production | 6 | 1 |
| symfony/mime | 8.1.10 | production | 5 | 3 |
| symfony/routing | 8.1.11 | production | 5 | 0 |
| league/commonmark | 2.10.7 | production | 5 | 0 |
| symfony/mailer | 8.1.10 | production | 4 | 0 |
| nesbot/carbon | 3.15.1 | production | 4 | 0 |
| egulias/email-validator | 4.0.4 | production | 3 | 3 |
| vlucas/phpdotenv | 5.8.0 | production | 2 | 0 |
| nette/utils | 4.1.6 | production | 1 | 0 |
| symfony/error-handler | 8.1.10 | production | 1 | 0 |
| laravel/pint | 1.32.1 | development | 1 | 0 |
| **Total** | | | **80** | **13** |

npm: `vite` 8.3.5 (critical: a network-exposed development server permits remote code execution) and `ws` (high: denial of service). Vite is a development dependency; the built assets do not run its server.

**Whether each advisory is exploitable in this application was not assessed.** Nothing was updated. Full detail: `composer audit` and `npm audit`.

### Identified security limitations
- No rate limiting on registration, crate or checkout.
- No password reset or email verification.
- Password rule is length only (minimum 8).
- No application-level security headers (for example Content Security Policy).
- Pages load fonts from Google, a third-party request.
- The local `.env` has `APP_DEBUG=true`; production must set it to `false`.
- `DatabaseSeeder` creates a test account with the factory's default password; it must not be run on a public server.

---

## 7. Application Logic

### Product lifecycle

```mermaid
flowchart LR
    N[Create product] --> P[Active, no variants<br/>hidden from shop]
    P --> V[Add variant] --> L[Listed in shop]
    L <--> AR[Archived<br/>not purchasable]
    AR --> DL[Soft deleted]
    DL -. demo nightly restore .-> AR
```

### Order lifecycle

```mermaid
stateDiagram-v2
    [*] --> pending : checkout (stock deducted)
    pending --> dispatched : admin
    pending --> cancelled : admin (stock returned if deducted)
    dispatched --> [*]
    cancelled --> [*]
```

### Checkout workflow

```mermaid
flowchart TD
    A[POST /checkout] --> B{Address valid?}
    B -- no --> X[Back with errors]
    B -- yes --> C{Crate empty?}
    C -- yes --> Y[Redirect to crate]
    C -- no --> T[Begin transaction]
    T --> L[Lock variants in id order]
    L --> K{All active, quantity 1-99, enough stock?}
    K -- no --> R[Roll back]
    K -- yes --> O[Create address, order, items]
    O --> D{Conditional decrement succeeded?}
    D -- no --> R
    D -- yes --> M[Commit] --> E[Clear crate, show confirmation]
```

### Stock reduction and restoration
- Stock is reduced with `UPDATE ... WHERE stock_quantity >= quantity`; anything other than one affected row aborts the order.
- Cancellation locks the order, requires `pending`, and returns stock only when `stock_deducted` is true, so orders that predate the column add nothing.
- Deleted variants still receive returned stock.

### Transactions and rollback

| Operation | Transaction | Rollback evidence |
|---|---|---|
| Checkout | Yes | **Tested**: mid-order exception and mid-order sell-out leave no order, items, address or stock change |
| Order status change | Yes | **Tested** for repeat cancellation |
| Product / variant create, variant update | Yes, with upload clean-up | **Code** |
| Nightly restore | Yes | **Code** |

**Concurrency notes.** `lockForUpdate()` has no row-locking effect on SQLite, so the conditional decrement is the effective guard. True concurrent requests were not tested. **Inferred:** administrator forms write an absolute stock number, so a form opened before a sale can overwrite that sale's deduction; a double-submitted checkout could create two orders.

---

## 8. Testing and Quality Assurance

### Test execution
Run with PHPUnit 12.5.43 on PHP 8.5.12, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, with compiled views redirected to a temporary folder and logging disabled. The local database file's SHA-256 was recorded beforehand and compared afterwards.

At audit:

```
OK (19 tests, 124 assertions)
```

After remediation:

```
OK (27 tests, 181 assertions)
```

### Coverage by category

| Category | Test file | Tests | Assertions | Result |
|---|---|---|---|---|
| Checkout, stock, rollback, cancellation | `tests/Feature/CheckoutStockTest.php` | 6 | 46 | Passed |
| Archive, soft delete, restore, scheduling | `tests/Feature/SoftDeleteCatalogueTest.php` | 11 | 76 | Passed |
| Audit defect regressions (added in remediation) | `tests/Feature/AuditDefectRegressionTest.php` | 8 | 57 | Passed |
| Home page smoke test | `tests/Feature/ExampleTest.php` | 1 | 1 | Passed |
| Placeholder unit test | `tests/Unit/ExampleTest.php` | 1 | 1 | Passed |
| **Total** | | **27** | **181** | **Passed** |

No line-coverage figure is available: neither Xdebug nor PCOV is installed.

### Temporary audit probes (not part of the repository)
Eight probe tests (72 assertions) were written outside the repository to confirm findings. A passing probe means the described behaviour is real: D1, D2, D3, admin route protection, confirmation ownership, admin self-assignment and page query counts.

Run against the pre-fix code, 7 of the 8 new tests failed; the eighth (home page image filenames) passed because the home page had no filename error.

The gallery test checks only that the buttons are wired up, because PHPUnit cannot run JavaScript.

### Fresh database verification
On a new temporary SQLite file: `migrate`, then `ColourSeeder`, `ProductTypeSeeder`, `ProductSeeder` and `ProductVariantSeeder`, run twice. Each run ended with 8 colours, 3 categories, 3 products with slugs, 24 variants and no foreign-key violations. `DatabaseSeeder` does not call these seeders, so they must be run individually, in that order.

### Untested functionality
No dedicated automated tests exist for:
- registration, login, logout and throttling;
- creating, editing, archiving and restoring products and variants through the forms (only description validation is covered);
- image uploads and clean-up;
- the stock update route, dispatching an order, order list filtering and dashboard figures;
- shop filtering and pagination, the product page, adding to and updating the crate, quantity limits;
- the account page;
- JavaScript behaviour, responsive layout and accessibility;
- concurrency and any database other than SQLite.

### Manual testing
No manual testing was performed during the original audit, and no manual test records were found in the repository. During remediation the gallery was checked in the built-in browser against a temporary database: all ten photographs opened and loaded; the close button, backdrop and Escape closed the lightbox; focus returned to the button; there were no console errors. The two How It Works images returned HTTP 200.

---

## 9. Performance and Maintainability

No load or response-time measurements were taken. Sizes below are file sizes.

### Assets

| Asset | Size | Gzipped |
|---|---|---|
| `app.css` | 185 KB | 40 KB |
| `app.js` | 126 KB | 40 KB |
| Font Awesome solid + brands (WOFF2) | 235 KB | — |
| `public/images/` total | about 100 MB | — |
| Ten gallery PNGs loaded by the home page | 27.5 MB | — |
| `hero.png` | 2.2 MB | — |

The gallery images have no `loading="lazy"`. The build in `public/build` is git-ignored, so deployment must run `npm run build`.

### Query efficiency
With 12 products in an isolated database, `/shop`, a product page, `/admin` and `/admin/inventory` each ran 5 queries, showing eager loading rather than per-row queries. `/admin/orders` ran 1 query with no orders present, which does not test the populated case.

Points to address:
- `inventory()` runs a random-ordered variants query whose result the view does not use.
- `CheckoutController::index()` loads addresses the view does not use.
- Product page recommendations are unbounded; account orders and inventory are unpaginated.
- Variant order is randomised on the admin product page.

### Code organisation
Conventional and readable, with the weight concentrated in `AdminController`. Also present: a stray `showOrder()` method inside `OrderItem`; unused views (`welcome`, `product`, `about`, `colour-guide`); published pagination templates for other CSS frameworks; colour ordering hard-coded by name in two queries; and a `README.md` that is mostly the Laravel default.

### Dependency management
Composer and npm lock files are present.

**PHP requirement mismatch (verified, still open).** `composer.json` declares `^8.3`, but the lock file needs **8.4.1 or later** (16 production packages and 1 development package). Composer's generated platform check enforces the same minimum at runtime. No locked package excludes 8.5. `composer check-platform-reqs --lock` passes on 8.5.12, the only version tested. `composer.json` was left unchanged because changing it also means rewriting the lock file.

### Scalability
Adequate for a small catalogue. Before meaningful traffic: move from SQLite to a server database (and test on it), add the foreign-key indexes, optimise images, and paginate the unbounded lists. These are recommendations; no capacity limit was measured.

---

## 10. Deployment and Configuration

### Runtime requirements
- PHP 8.4.1 or later (from the lock file, not the `^8.3` in `composer.json`), for both the command line and the web server, with the standard Laravel extensions and the PDO driver for the chosen database.
- Composer 2; Node.js `^20.19` or `>=22.12` for the build.
- Writable `storage/` and `bootstrap/cache/`.
- A web server pointing at `public/`.

### Build and release commands

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

`composer setup` performs an initial local setup. `storage:link` is needed for uploaded images and is not mentioned in the README.

### Database migrations
18 migrations, all applied to the local database. Rolling back the soft-delete migration makes deleted records visible again (still archived). The `stock_deducted` migration leaves existing orders `false`.

### Environment configuration (names only)
`APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `DB_*`, `SESSION_*`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`, `MAIL_*`, `LOG_*`, `DEMO_AUTO_RESTORE`.

For production: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`. With `APP_ENV=demo`, Laravel does not prompt before destructive database commands.

### Scheduled tasks
One cron entry:

```cron
* * * * * cd /path/to/floofers && php artisan schedule:run >> /dev/null 2>&1
```

No queued jobs are defined, so no queue worker is currently needed.

### Hosting requirements
Persistent storage for the database (if SQLite) and `storage/app/public`; HTTPS; cron access if the demo restore is used. Hosts limited to PHP 8.3 or 8.4.0 cannot run this lock file. The filename-case defect (D6) is resolved; no other static image reference has a case mismatch.

### Administrator provisioning
No command or screen creates an administrator; `is_admin` must be set directly in the database.

---

## 11. Findings and Recommendations

### Verified strengths

| # | Strength | Evidence |
|---|---|---|
| ST1 | Checkout is atomic and cannot take stock below zero | Tested |
| ST2 | Prices are calculated server-side; order lines snapshot name and price | Code |
| ST3 | Cancellation returns stock once, and only if it was taken | Tested |
| ST4 | Soft delete preserves history, identifiers and stock | Tested |
| ST5 | Admin routes and order confirmations are access-controlled | Tested |
| ST6 | CSRF, escaping and bound queries used consistently | Code |
| ST7 | Demo restore is double-gated and idempotent | Tested |
| ST8 | Key pages use eager loading | Tested |

### Defects and corrective actions

| ID | Priority | Original defect | Evidence at audit | Status and corrective action |
|---|---|---|---|---|
| D1 | High | Admin order page never showed the town or city: the view read `address->city`, the column is `town_city` | Tested | **Resolved.** `admin/orders/show.blade.php` reads `town_city` |
| D2 | High | Catalogue seeders failed on an empty database: `Coloured Shampoo` was created, `Shampoo` was looked up | Tested | **Resolved.** `ProductSeeder` looks up `Coloured Shampoo`, the name the local data already uses |
| D3 | Medium | Creating or updating a product with an empty description returned HTTP 500 | Tested | **Resolved.** Description is `required` in both requests, matching the NOT NULL column; forms mark the field required |
| D4 | Medium | Gallery "Enlarge" buttons did nothing: lightbox markup existed with no script, and Git history holds none | Code | **Resolved.** The existing lightbox markup is wired with Alpine.js |
| D5 | Medium | Home page links hard-code category IDs (2, 6, 7) | Code | **Open.** A freshly seeded database assigns IDs 1, 2 and 3, so the links to 6 and 7 would match nothing |
| D6 | Medium | `img-8.png` and `img-11.png` were requested; the files are `IMG-8.png` and `IMG-11.png` | Code | **Resolved.** References corrected in `pages/how-it-works.blade.php` |
| D7 | Low | Uploaded product images are never displayed | Code | **Open** |
| D8 | Low | Footer social links point to `#` | Code | **Open** |
| D9 | Low | Found during remediation: templates use `x-cloak`, but no CSS rule hides it, so hidden elements may flash before Alpine.js starts | Code | **Open** |

### Known limitations

| ID | Limitation |
|---|---|
| L1 | No payment processing |
| L2 | No order or account emails |
| L3 | No password reset, email verification or profile editing |
| L4 | No order detail from the account page; saved addresses are not reusable |
| L5 | No delivery charge or tax calculation; total equals subtotal |
| L6 | No management screens for categories, colours or administrators |
| L7 | Crate is stored only in the session |
| L8 | Re-running `ProductVariantSeeder` on existing data resets stock to 0 and prices to seed values |

### Recommendations by priority

These are recommendations, not confirmed faults beyond the references given. None were applied.

**Immediate**
1. Commit the audited and remediated work. It is not in version control.
2. Update Composer and npm dependencies to patched releases, then rerun the tests.
3. ~~Fix D1 and D2.~~ Done.

**High**
4. Fix D5 (D3, D4 and D6 are done).
5. Keep `APP_DEBUG=false` and secure cookies in any hosted environment.
6. Add payment processing before taking real orders (L1).

**Medium**
7. Move admin authorisation to middleware or a gate on a route group.
8. Change stock edits to adjustments, or reject stale updates; guard against double submission.
9. Add rate limits to registration and checkout; add password reset.
10. Add tests for authentication, admin CRUD, uploads and the crate.
11. Compress and resize images; lazy-load the gallery.
12. Align the `composer.json` PHP requirement with the lock file.

**Low**
13. Split `AdminController`; introduce Form Requests.
14. Remove dead code, unused views, the unused route and unused font build.
15. Add foreign-key indexes; improve focus handling and contrast; rewrite the README; fix D7 to D9.

---

## 12. Technical Reference

### Key files

| Area | Path |
|---|---|
| Routes | `routes/web.php`, `routes/console.php` |
| Bootstrap | `bootstrap/app.php`, `bootstrap/providers.php` |
| Controllers | `app/Http/Controllers/` |
| Models | `app/Models/` |
| Scheduled command | `app/Console/Commands/RestoreDeletedCatalogue.php` |
| Demo setting | `config/demo.php` |
| Migrations and seeders | `database/migrations/`, `database/seeders/` |
| Theme and scripts | `resources/css/app.css`, `resources/js/app.js` |
| Layouts and components | `resources/views/layouts/`, `resources/views/components/` |
| Tests | `tests/`, `phpunit.xml` |

### Framework components used
Eloquent ORM and soft deletes, route-model binding, validation, session authentication, throttle middleware, database transactions and pessimistic locks, filesystem public disk, Artisan commands, task scheduler, pagination, anonymous Blade components, Vite integration.

### Useful commands

| Command | Purpose |
|---|---|
| `composer dev` | Run local development processes |
| `php artisan test --compact` | Run tests |
| `npm run build` | Compile assets |
| `php artisan migrate:status` | Migration state |
| `php artisan route:list --except-vendor` | Application routes |
| `php artisan schedule:list` | Scheduled tasks |
| `php artisan catalogue:restore-deleted` | Restore deleted records (demo only) |
| `composer audit` / `npm audit` | Dependency advisories |

### Direct dependency versions

| Composer (production) | Version |
|---|---|
| laravel/framework | 13.40.0 |
| laravel/tinker | 3.0.2 |
| mallardduck/blade-lucide-icons | 2.0.39 |

| Composer (development) | Version |
|---|---|
| fakerphp/faker | 1.24.1 |
| laravel/boost | 2.11.2 |
| laravel/pail | 1.2.7 |
| laravel/pao | 1.1.5 |
| laravel/pint | 1.32.1 |
| mockery/mockery | 1.6.15 |
| nunomaduro/collision | 8.9.5 |
| phpunit/phpunit | 12.5.43 |

| npm | Version |
|---|---|
| @fortawesome/fontawesome-free | 7.3.1 |
| alpinejs | 3.17.5 |
| swiper | 14.4.0 |
| tailwindcss / @tailwindcss/vite | 4.3.4 |
| vite | 8.3.5 |
| laravel-vite-plugin | 3.2.1 |
| concurrently | 10.0.6 |
| @laravel/multiplex (optional) | 0.4.5 |
