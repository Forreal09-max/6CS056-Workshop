# Workshop 4 · Training Institute

This branch extends the Workshop 2 Laravel app with staff accounts and course ownership. Staff can create and manage their own courses. Administrators can manage every course. All signed-in users share the student directory.

## Run locally

Use PHP 8.3 or later, Composer 2 and the PDO SQLite extension. This branch was tested on PHP 8.4 with SQLite. The Blade views use the stylesheet in `public/css`.

From the project directory, use a new SQLite database for Workshop 4. Run these commands in PowerShell on first setup.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate --seed
php artisan serve
```

Open [the staff portal](http://127.0.0.1:8000). Choose **Register** to create a staff account. The example environment seeds the local administrator as `admin@example.com` with password `Admin@123`. Set `WORKSHOP_ADMIN_EMAIL` and `WORKSHOP_ADMIN_PASSWORD` in your local `.env` before the first seed to choose different credentials. Running the seeder again preserves the existing administrator's password.

If your Workshop 2 database already contains courses, keep that database and point `DB_DATABASE` in the Workshop 4 `.env` at a new SQLite file. The ownership migration requires an empty courses table because those older records have no recorded owner.

## Verify the workshop

```powershell
php artisan test
```

The suite uses an in-memory SQLite database. The first 12 methods in `tests/Feature/Workshop4Test.php` follow the handout's test cases in order. The remaining feature tests check shared students, owner operations, navigation and repeatable admin seeding. The [Word test report](docs/Workshop4-Test-Report.docx) includes the results for each required case.

## Where to find the changes

- `routes/web.php` groups the registration and login routes for guests and the resource routes and POST logout for authenticated users.
- `app/Http/Controllers/AuthController.php` handles registration, sign-in and sign-out.
- `app/Providers/AppServiceProvider.php` defines the `manage-course` Gate. `CourseController` uses it for individual courses and scopes the course list to the signed-in user's role.
- `database/migrations` and `database/seeders/AdminSeeder.php` add the role and required owner, and provision the administrator.

The starting code is on this repository's [Workshop 2 branch](https://github.com/Forreal09-max/6CS056-Workshop/tree/Workshop2).
