# RentMasters

A holiday rental platform built as a team project for a university course on web application development
(February–May 2025). Guests search for properties and book them; owners publish and manage their properties; an
administrator manages users, roles, bookings and reviews.

**PHP · Laravel 11 · Blade · Eloquent · MySQL · Tailwind CSS · Vite · PHPUnit**

## Features

- **Guests:** search properties by text, maximum price, rooms and bathrooms, sort by price, paginated results,
  property pages with their reviews, bookings and a "my bookings" page.
- **Owners:** publish properties with photos, edit them and see them in "my properties".
- **Administrators:** CRUD for users, roles, properties, bookings and reviews.
- **Access control:** login and logout, an authentication middleware, and a role middleware that protects each
  group of routes (admin, owner, guest).

## Structure

- `app/Http/Controllers`: 10 controllers (home and search, login, sign-up, profile, properties, bookings, reviews,
  users, roles).
- `app/Http/Middleware`: `CheckAuthentication` and `CheckRole`.
- `app/Models`: `User`, `Role`, `Property`, `Rent` (booking) and `Review`, with Eloquent relationships.
- `database/`: migrations and seeders with sample data.
- `resources/views`: Blade templates styled with Tailwind CSS.
- `tests/`: PHPUnit unit and feature tests.

## Running it

You need PHP 8.2, Composer, Node.js and MySQL.

```bash
composer install
npm install
cp .env.example .env            # set your MySQL credentials
php artisan key:generate
php artisan migrate --seed
php artisan storage:link        # property photos
npm run dev                     # in one terminal
php artisan serve               # in another; open http://localhost:8000
```

The seeders create one test account per role:

| Role | Email | Password |
|---|---|---|
| Administrator | admin@test.com | admin123 |
| Owner | owner@test.com | owner123 |
| Guest | user@test.com | user123 |

Run the tests with `php artisan test`.

## My part

I'm David Mas ([@davidmasdev](https://github.com/davidmasdev); my university commits appear as `dma72-ua`). I built:

- Login and logout, the authentication middleware and role-based route protection.
- The search and filters on the home page, and pagination.
- The reviews controller and views.
- The navigation bar, the "my bookings" and "my properties" pages, and responsive layout fixes.
