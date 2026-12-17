# CraveBooks

CraveBooks is a book discovery and promotion booking platform built as a practical Laravel and Vue 3 project. Readers can browse a public book catalogue; authors can manage their books and request promotion packages; administrators can review authors, promotion orders, contact inquiries and newsletter subscribers.

## Contents

- [Technology](#technology)
- [Features](#features)
- [Requirements](#requirements)
- [Local setup](#local-setup)
- [Demo accounts](#demo-accounts)
- [Stripe test checkout](#stripe-test-checkout-optional)
- [Application structure](#application-structure)
- [API overview](#api-overview)
- [Data and assumptions](#data-and-assumptions)
- [Useful commands](#useful-commands)

## Technology

- **Backend:** PHP 8.3 (`^8.3`), Laravel 13, Laravel Sanctum
- **Frontend:** Vue 3, Vue Router, Vite 8, Tailwind CSS 4
- **Database:** SQLite for the simplest local setup; MySQL is also supported
- **Payments:** Stripe hosted Checkout using the official `stripe/stripe-php` SDK; a no-charge demo confirmation is available when Stripe is not configured
- **Uploads:** Laravel public storage disk

The API is versioned under `/api/v1`. The Vue single-page application is served by Laravel and uses same-origin session authentication with Sanctum.

## Features

### Public experience

- Responsive homepage and book catalogue
- Book detail pages with cover, author, description and price
- Contact inquiry form
- Newsletter subscription form

### Author workspace

- Author registration and sign-in
- Dashboard with book, confirmed promotion and spending summaries
- Create, update and soft-delete author-owned books
- Upload and replace book covers
- Browse promotion packages, choose a book and date, and place an order
- Track pending, confirmed, failed and expired promotion orders

### Admin workspace

- Dashboard with author, book, order, inquiry and subscriber counts
- Browse authors and promotion orders
- Review contact inquiries and send a reply
- View newsletter subscribers

### Main application pages

| Role | Pages |
| --- | --- |
| Public | `/`, `/books`, `/books/:id`, `/contact`, `/login`, `/register` |
| Author | `/author`, `/author/books`, `/author/promotions`, `/author/checkout`, `/author/orders` |
| Admin | `/admin`, `/admin/authors`, `/admin/orders`, `/admin/inquiries`, `/admin/subscribers` |

### Payment flow

- With `STRIPE_SECRET` configured, the server creates a Stripe Checkout Session using the saved plan price. The browser is redirected to Stripe-hosted checkout.
- The server verifies the Checkout Session with Stripe when the author returns. Pending Stripe orders can also be checked from the author’s order list.
- Without `STRIPE_SECRET`, the app confirms an explicitly labeled **demo booking**. It does not collect payment details or charge money.
- If Stripe is configured but rejects a checkout request, the order is not silently marked as paid or switched to demo mode.

## Requirements

- PHP 8.3 or newer with Composer-required extensions. Use `pdo_sqlite` for SQLite or `pdo_mysql` for MySQL.
- Composer 2
- Node.js 20.19+ or 22.12+ and npm (required by the installed Vite version)
- SQLite, or MySQL 8+ if using MySQL

## Local setup

### 1. Create the environment file

```bash
cp .env.example .env
```

Set `APP_URL` to the same host and port you will open in the browser:

```dotenv
APP_URL=http://127.0.0.1:8000
```

### 2. Configure SQLite (recommended for evaluation)

Create the database file:

```bash
touch database/database.sqlite
```

In `.env`, set the SQLite connection and an absolute path to that file. Replace `/absolute/path/to/project` with the full path to this checkout:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/project/database/database.sqlite
```

The app will create its tables in this file during migration. To use MySQL instead, create a database and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`.

### 3. Install dependencies, create the app key, migrate and seed

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

The seeder creates the demo admin, demo author, sample books and four promotion plans. The seeders use `ADMIN_*` and `DEMO_AUTHOR_*` values from `.env`.

### 4. Build the frontend

```bash
npm run build
```

### 5. Start the application

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). For frontend hot reload during development, run `npm run dev` in a second terminal.

### SQLite data location

With the setup above, application data is stored in `database/database.sqlite`. To inspect it, use a SQLite client such as DB Browser for SQLite, or the `sqlite3` command-line tool.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@cravebooks.test` | `AdminBooks123!` |
| Author | `maya@cravebooks.test` | `AuthorBooks123!` |

These accounts are for local evaluation only. Change `ADMIN_*` and `DEMO_AUTHOR_*` before seeding a shared environment. Never use these passwords in production.

## Stripe test checkout (optional)

Add a valid Stripe **secret test key** to the project’s `.env` file:

```dotenv
STRIPE_SECRET=sk_test_...
```

`STRIPE_KEY=pk_test_...` is optional for Stripe-hosted Checkout. A webhook signing secret is not used by this project. After changing `.env`, run:

```bash
php artisan config:clear
```

Restart the Laravel server and start a **new** booking to try Stripe Checkout. Use Stripe test card details from the [Stripe testing guide](https://docs.stripe.com/testing). Keep secret keys in `.env`; do not commit them or put them in frontend code.

Because this version does not use webhooks, the server checks payment status when the author returns from Checkout or refreshes the order list. An order cannot update in the background while the author is away from the site. Without a configured Stripe secret, the app stays in no-charge demo mode.

## Application structure

```text
app/
  Http/Controllers/Api/V1/   Versioned API controllers, grouped by public, author and admin
  Http/Requests/             Input validation and request authorization
  Http/Resources/             Consistent JSON response resources
  Models/                     Eloquent models and relationships
  Policies/                   Book ownership authorization
  Services/                   Stripe Checkout session creation and verification
resources/js/
  components/                 Shared interface components
  layouts/                    Public, author and admin application shells
  pages/                      Vue Router pages grouped by role
  api.js                      Shared API client
routes/
  api.php                     /api/v1 JSON API routes
  web.php                     Vue application entry and SPA fallback
database/
  migrations/                 Schema changes
  seeders/                    Demo accounts, books and promotion plans
```

## API overview

All JSON endpoints are under `/api/v1`.

| Area | Example endpoints | Access |
| --- | --- | --- |
| Public catalogue | `GET /books`, `GET /books/{book}` | Public |
| Public forms | `POST /contact-inquiries`, `POST /newsletter-subscriptions` | Public, rate-limited |
| Authentication | `POST /auth/register`, `POST /auth/login`, `GET /auth/me`, `POST /auth/logout` | Public or signed-in session |
| Author workspace | `GET /author/dashboard`; `GET/POST /author/books`; `GET/PUT/PATCH/DELETE /author/books/{book}`; `GET /author/promotion-plans`; `GET/POST /author/promotion-orders`; `POST /author/promotion-orders/confirm-checkout` | Signed-in author |
| Admin workspace | `GET /admin/dashboard`, `GET /admin/authors`, `GET /admin/promotion-orders`, `GET /admin/contact-inquiries`, `POST /admin/contact-inquiries/{contactInquiry}/reply`, `GET /admin/newsletter-subscribers` | Signed-in admin |

Author and admin routes use Sanctum authentication and role middleware. Book policies ensure authors can only update or delete their own books. Promotion amounts are read from the plan on the server rather than trusted from the browser.

## Main data entities

| Entity | Purpose |
| --- | --- |
| `User` | Author or admin identity and role |
| `Book` | Author-owned title, description, cover and price; soft-deleted to preserve order history |
| `PromotionPlan` | USD package, saved price, features and display order |
| `PromotionOrder` | Author, book, plan, requested date, payment provider/reference and order status |
| `ContactInquiry` | Public contact message and optional admin reply |
| `NewsletterSubscriber` | Unique subscriber email address |

## Data and assumptions

The brief did not prescribe promotion tiers, prices or currency, so the demo seeds these USD packages:

| Promotion plan | Price |
| --- | ---: |
| Starter Shelf | $8.99 |
| Spotlight Feature | $17.99 |
| Bestseller Boost | $34.99 |
| Author’s Choice | $59.99 |

- The demo author account owns three sample books: *A Map of Quiet Things*, *The Last Orchard* and *Letters from the Monsoon*.
- Existing demo prices from an earlier INR setup were converted at an illustrative rate of ₹100 per $1. This was a data migration, not a live exchange rate.
- Promotion orders record the requested book, plan, date, payment provider and status. Newsletter distribution, social posting and campaign scheduling are not automated by this practical task.
- Deleting an author’s book is a soft delete so existing order history can continue to reference it.
- Covers accept JPG, PNG or WebP up to 4 MB and are stored on Laravel’s public disk. The included sample covers are local SVG illustrations.
- Local email uses Laravel’s `log` mailer. Contact replies appear in `storage/logs/laravel.log`; configure SMTP in `.env` to deliver real email.
- No Stripe credentials are included in the repository. Without a valid secret key, demo checkout confirms a booking but does not represent a payment.

## Useful commands

```bash
php artisan route:list --path=api/v1   # inspect API routes
php artisan migrate:status             # inspect database migrations
php artisan migrate --seed              # migrate and seed demo data
php artisan test                        # run the PHPUnit suite
npm run dev                              # Vite development server
npm run build                            # production frontend build
```
