# laravel-gym-membership

Laravel gym membership manager with members, membership plans, plan assignments, fitness classes with trainer scheduling, class check-ins/attendance, payments, users, roles, a dashboard, and activity logs.

## Tech Stack

- PHP 8.5
- Laravel 13
- SQLite
- Blade + Bootstrap 5 + Font Awesome

## Features

- Dashboard with member count, active memberships, active plans, classes today, memberships expiring soon, and monthly revenue
- Member registry with member codes, optional photo, and membership/attendance history
- Membership plans (duration + price) with active/inactive status
- Membership assignments linking a member to a plan with start/end dates and active/expired/cancelled status
- Fitness classes with trainer, schedule, and capacity
- Class check-in/attendance tracking with capacity enforcement
- Payment records per membership (cash/card)
- Role-based access: owner, trainer, receptionist, viewer
- Search and filter controls on every list page
- Activity logs

## Roles

| Role | Access |
|------|--------|
| owner | Everything |
| trainer | Plans, classes, attendance |
| receptionist | Members, memberships, payments, attendance |
| viewer | Dashboard only |

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

`.env` is preconfigured for SQLite:

```env
DB_CONNECTION=sqlite
```

Create the database file if it does not exist:

```bash
touch database/database.sqlite
```

Run:

```bash
php artisan migrate --seed
php artisan serve
php artisan test
```

## Demo Login

| Email | Role | Password |
|-------|------|----------|
| owner@example.com | Owner | password |
| trainer@example.com | Trainer | password |
| receptionist@example.com | Receptionist | password |
| viewer@example.com | Viewer (inactive account) | password |

## Branching & promote

```
feature/*  →  develop (dev)  →  qa  →  main (production)
```

1. Open a PR from `feature/<name>` into `develop`.
2. After QA sign-off on `develop`, run **Actions → Promote** (`develop` → `qa`).
3. After QA environment verification, run **Promote** (`qa` → `main`).
4. CI (PHPUnit) must pass on every PR to `develop`, `qa`, and `main`.
