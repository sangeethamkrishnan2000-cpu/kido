# Kido: Restaurant Table Booking API

Kido is a REST API for booking tables at multi-branch restaurants, built with **Laravel 13** and **PHP 8.3+**. Customers browse branches, view their tables (desks), and book one. Planned extras are reviews, menus and promo offers.

> **Status: in active development.** The data model, seeders, token login and branch/desk listing are in place. The booking endpoints are the next milestone. See the [Roadmap](#roadmap).

## Tech stack

| Area | Choice |
|---|---|
| Language / framework | PHP 8.3+, Laravel 13 |
| Authentication | Laravel Sanctum (personal access tokens) |
| Database | MySQL (development), SQLite in-memory (tests) |
| Testing | PHPUnit 12, Laravel feature tests with `RefreshDatabase` |
| Code style | Laravel Pint |
| CI | Jenkins pipeline (`JenkinsFile`): install, prepare env, run tests |
| Workflow | Feature branches merged through pull requests |

## Data model

```
users ─┬─< bookings >── desks >── branches
       │                              │
       └─< reviews >──────────────────┤
                                      ├─< menus
offers (standalone promo codes)       └─< desks
```

| Table | Purpose | Key fields |
|---|---|---|
| `branches` | A restaurant location | name, location, address, cuisines, opening/closing time, images, `facilities` (JSON) |
| `desks` | A bookable table in a branch | name, `no_of_seats`, `is_available`, `branch_id` |
| `bookings` | A user's reservation of a desk | `user_id`, `desk_id`, `branch_id`, `booking_for`, `is_active` |
| `reviews` | Ratings for a branch, optionally tied to a booking | rating, title, comment, status (`pending`/`approved`/`rejected`), `is_verified`, soft deletes |
| `menus` | Menu images per branch | `menu_images`, `branch_id` |
| `offers` | Promo codes | unique `code`, percentage/fixed discount, min order, max discount, validity window, usage limits, soft deletes |
| `error_logs` | Application error records | file name, line, exception, message |

Foreign keys use `constrained()->cascadeOnDelete()`, so deleting a branch removes its desks and bookings. `reviews.booking_id` uses `nullOnDelete()`, so a review survives if its booking is deleted.

## API

Base URL: `/api`

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| `POST` | `/login` | none | Validates email and password (8–15 chars), returns a Sanctum token |
| `GET` | `/user` | Bearer token | Returns the authenticated user |
| `GET` | `/branches` | none | Lists branches, newest first, 10 per page |
| `GET` | `/branches/{branch_id}/desks` | none | Lists a branch's desks, 10 per page; `404` if the branch doesn't exist |
| `GET` | `/users` | Bearer token | Lists users |
| `PUT` | `/users/{id}` | Bearer token | Updates name and email (email must be unique) |
| `DELETE` | `/users/{id}` | Bearer token | Deletes a user |

### Example: log in

```http
POST /api/login
Content-Type: application/json

{ "email": "test@example.com", "password": "password" }
```

```json
{
  "message": "Login successful",
  "data": {
    "user": { "id": 1, "name": "Test User", "email": "test@example.com" },
    "token": "1|xxxxxxxxxxxxxxxx"
  }
}
```

Validation errors return `422` with field-level messages.

## Getting started

Requirements: PHP 8.3+, Composer, MySQL (or SQLite), Node.js (only for front-end assets).

```bash
git clone https://github.com/sangeethamkrishnan2000-cpu/kido.git
cd kido
composer install
cp .env.example .env        # then set your DB_* values
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Seeding creates:
- two test users, `test@example.com` and `demo@example.com`, both with password `password`
- 20 branches with realistic cuisines
- 10 desks per branch, named `T1`–`T10`

## Running tests

```bash
php artisan test
```

Tests run against an in-memory SQLite database (configured in `phpunit.xml`), so they don't touch your development data. The suite covers login (success, wrong password, validation, token access), branch and desk listing (pagination, per-branch filtering, 404), and the protected user endpoints (auth required, list, update, unique email, delete).

## Roadmap

- [x] Schema for branches, desks, bookings, reviews, menus, offers, error logs
- [x] Factories and seeders
- [x] Sanctum token login
- [x] Paginated branch and desk listing
- [x] Jenkins CI pipeline
- [ ] Booking endpoints: create, list my bookings, cancel
- [ ] Availability check (no double-booking a desk for the same slot)
- [ ] User registration and logout
- [ ] Reviews, menus and offers endpoints
- [ ] API resources for consistent response shapes
- [ ] Feature tests for every endpoint

## Author

**Sangeetha M**, backend developer (PHP / Laravel).
