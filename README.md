# Hostel Visitors Sign-In System (Laravel)

This folder holds the project files. It does NOT include Laravel itself
(the `vendor` folder is too big to ship), so you add these files on top of a fresh
Laravel project. It takes about 5 minutes.

## Requirements
PHP 8.2 or newer, Composer, and Laravel 11 or 12.

## Setup

1. Create a fresh Laravel project:

       composer create-project laravel/laravel hostel-visitors

2. Copy everything from THIS folder into the `hostel-visitors` folder.
   Say "yes" when asked to replace files (`routes/web.php`, `app/Models/User.php`
   and `database/seeders/DatabaseSeeder.php` are replaced on purpose).

3. In `hostel-visitors/.env`, set the time zone so times show correctly:

       APP_TIMEZONE=Africa/Kampala

4. Create the tables and sample data, then start the server:

       cd hostel-visitors
       php artisan migrate --seed
       php artisan serve

5. Open http://127.0.0.1:8000 and sign in. Every sample account uses the password `password`:

   | Email              | Role     | Starts on |
   |--------------------|----------|-----------|
   | guard@hostel.ug    | Guard    | /guard    |
   | manager@hostel.ug  | Manager  | /manager  |
   | admin@hostel.ug    | Admin    | /admin    |

Laravel uses SQLite by default, so no database setup is needed. To use MySQL,
change the `DB_` lines in `.env` before step 4.

## How the files connect

    Blade page -> public/js/*.js -> routes/web.php -> Controller -> Model -> Database

- `resources/views/*.blade.php` are the pages. They share `layouts/app.blade.php` (the navbar).
- `public/js/common.js` has `sendRequest()`, which sends requests to Laravel with the CSRF token.
- `routes/web.php` lists every URL and which role may use it (`RoleMiddleware`).
- Controllers check the data (`validate`) and save it using the Models.
- Migrations in `database/migrations` create the tables: users (with role), residents, visits.

## Ideas for next steps
- Send an SMS or email to the resident when a visitor checks in (see the comment in `VisitController@store`).
- Add pagination or date filters to the visit history.
- Add a CSV export on the manager page.
