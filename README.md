# Atup-atup Falls — Hiking Permit Booking System

A Laravel 11 web application that lets visitors book hiking permits for **Atup-atup Falls**
in Barangay Culandanum, Aborlan, Palawan (entry point: Sitio Manaile, Brgy. Dumanguena,
Municipality of Narra). Administrators can cap bookings per day, manage users, and
curate the gallery of places to visit.

## Features

### Public / Visitor
- Modern landing page with hero, how-it-works steps, and a gallery of **Places to visit**.
- Self-service **Register** and **Login**.

### User area
- Personal **Dashboard** with booking stats.
- **Create booking** with a live availability checker (real-time remaining slots for the chosen day).
- **My bookings** list with status badges (pending / approved / rejected / cancelled / completed).
- **View booking** with reference number, meeting point, admin remarks, and cancel action.

### Admin area
- **Dashboard** with totals, next 7 days capacity, recent activity, and upcoming hikes.
- **Bookings** — filter by status / date / search, view, approve / reject / complete / cancel, add remarks, delete.
- **Users** — list with booking counts, view profile + history, promote to admin, delete.
- **Daily Limits** — set global defaults, override per day, or fully close a day; next 30 days calendar preview.
- **Places** — CRUD with image upload and sort order.

## Tech stack

- **Laravel 11** (PHP 8.2+)
- **SQLite** (zero-config; lives in `database/database.sqlite`)
- **Blade** templates + **Tailwind CSS** (loaded via CDN — no build step required)
- **Inter** font via Google Fonts

## Quick start

```bash
cd atupatup

composer install
cp .env.example .env
php artisan key:generate

php artisan migrate:fresh --seed
php artisan storage:link

php artisan serve
```

Open <http://127.0.0.1:8000>.

### Seeded accounts

| Role  | Email                     | Password |
|-------|---------------------------|----------|
| Admin | `admin@atupatup.test`     | `password` |
| User  | `user@atupatup.test`      | `password` |

Six sample **places to visit** are seeded and appear on the public landing page.

## Project structure highlights

- `app/Models/{User, Booking, DailyLimit, Place, Setting}.php`
- `app/Services/BookingAvailability.php` — central availability logic (uses per-day overrides and a global default).
- `app/Http/Controllers/` — public + user controllers.
- `app/Http/Controllers/Admin/` — admin controllers.
- `app/Http/Middleware/AdminMiddleware.php` — `admin` route alias.
- `routes/web.php` — all routes grouped by guest / auth / admin.
- `resources/views/layouts/{app, admin}.blade.php` — public and admin shells.

## Booking rules

- A booking is **pending** on creation and counts against the daily slot pool.
- Remaining slots for a date = `(override.max_visitors ?? default_daily_limit) − Σ visitors of pending+approved bookings on that date`.
- If the admin closes a day, no new bookings are allowed.
- Users can cancel bookings while they are `pending` or `approved`.

## Customizing

- Default daily limit and max visitors per booking are configurable in **Admin → Daily Limits**.
- The **Places** gallery is fully admin-controlled (images optional — a tasteful placeholder renders when none is set).
- The brand palette is defined inline in the Tailwind config of each layout (`brand-*` emerald scale).

## Tested

- `GET /` landing page renders with the places gallery.
- `GET /login`, `/register` render.
- Login as `admin@atupatup.test` redirects to the admin dashboard.
- Login as `user@atupatup.test` → create booking → slot counter decrements live.
- Admin can filter bookings, flip status, and adjust per-day caps.
