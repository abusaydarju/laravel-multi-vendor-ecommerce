# Laravel Multi-Vendor E-commerce

A production-style multi-vendor marketplace built with Laravel — vendor
onboarding with approval, order split per vendor, commission and payout
management, and cash-on-delivery checkout designed for Bangladesh.

Built by **Abu Sayd** ([Laravel Doctor](https://webdevloper.koyrabazar.com)),
founder of [Koyra Bazar](https://www.koyrabazar.com), a live multi-vendor
e-commerce platform. This repository is a clean showcase version of the
architecture used in production — no production code or customer data.

## Features

- Product catalog with categories and search
- Cart and guest COD checkout with delivery-zone charges (Dhaka ৳80 / outside ৳120)
- Vendor registration with admin approval (default commission 5%, configurable per vendor)
- Vendor product submission with admin approval
- Order split into per-vendor sub-orders with commission calculation
- Vendor balance from delivered orders and payout requests (bKash / bank)
- Admin: vendor approval, product approval, order management, payout management
- Role-based auth: customer / vendor / admin
- Tracking-ready events: ViewContent, AddToCart, InitiateCheckout, Purchase
  (data-layer hooks for Meta Pixel / CAPI / GA4, placeholder IDs in `.env.example`)

## Screenshots

All screenshots use the seeded fake demo data.

**Catalog** — approved products from approved vendors, with categories and search.

![Catalog home page](docs/screenshots/home.png)

**Product page** — price, stock and seller shop.

![Product detail page](docs/screenshots/product.png)

**COD checkout** — guest checkout with delivery-zone charges and order summary.

![Cash on delivery checkout](docs/screenshots/checkout.png)

**Vendor dashboard** — approval status, commission rate, available balance and sub-orders.

![Vendor dashboard](docs/screenshots/vendor-dashboard.png)

**Admin dashboard** — pending vendors, products, orders and payouts at a glance.

![Admin dashboard](docs/screenshots/admin.png)

## Tech stack

PHP 8.3 · Laravel 13 · MySQL-ready (SQLite for local demo and tests) ·
Blade · Tailwind CSS · PHPUnit · GitHub Actions

## Installation

```bash
git clone https://github.com/abusaydarju/laravel-multi-vendor-ecommerce.git
cd laravel-multi-vendor-ecommerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

For MySQL, set the `DB_*` values in `.env` (see the commented example in
`.env.example`) before running migrations.

## Demo accounts (seed data only)

Password for all demo accounts: `password`

| Role | Email |
|---|---|
| Admin | admin@example.com |
| Vendor (approved) | vendor1@example.com |
| Vendor (approved) | vendor2@example.com |
| Customer | customer@example.com |

Seed data is clearly fake: demo shops, demo products and one delivered demo
order so vendor balance and payout screens have data.

## Tests

```bash
php artisan test
```

Feature tests cover catalog/search, guest COD checkout with order split and
commission calculation, delivery zones, vendor balance/payout flow, admin
approvals and role enforcement. Tests run on SQLite in-memory, so no
database service is needed. GitHub Actions runs the suite on every push
and pull request.

## Architecture

See [docs/architecture.md](docs/architecture.md) for the order-split and
commission design.

## Production extensions

This showcase intentionally excludes real payment gateways, courier APIs,
supplier sync and push notifications. Those integrations exist in the
production systems this demo is modeled on and are added per client project.

## Need a system like this?

I build multi-vendor, single-vendor, reseller/dropshipping and COD landing
systems for Bangladesh and remote clients worldwide.
Website: https://webdevloper.koyrabazar.com · Email: abusaydarju@gmail.com

© Abu Sayd. All rights reserved.
