# Zamani House

Zamani House is a fictional luxury coastal hotel concept for Diani Beach, Kenya. It is a Laravel UI sample inspired by common patterns across Kenyan hotel websites: a prominent booking bar, clear room inventory, resident rates, dining venues, wellness, experiences, offers, events, and a reservation-request flow.

The hotel, rates, contact details, availability, and events are illustrative rather than a real commercial offer.

## What is included

- Laravel 13 + Blade frontend
- Tailwind CSS 4 design system with custom motion tokens
- Cinematic Pixabay video hero and optimized local media assets
- Interactive availability check with stale-request protection
- Reservation-request dialog with validation, normalized input, timeout states, offline notice, and duplicate-submit prevention
- SQLite persistence for booking inquiries
- Database-backed idempotency constraint for repeated requests
- Security headers, CSRF protection, rate limits, and feature tests

## Local setup

Requirements: PHP 8.3 with the SQLite extension, Composer, Node.js, and npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```

Then open `http://127.0.0.1:8000`.

During development you can run Vite separately:

```bash
npm run dev
```

## Verification

```bash
php artisan test
npm run build
composer audit
npm audit
```

## Media

Photography and video are from Pixabay contributors and are bundled locally for this demonstration. Attribution details are in `public/media/credits.json`.
