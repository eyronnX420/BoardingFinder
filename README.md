# BoardingFinder — Local Boarding House Locator System

BoardingFinder is a Laravel-based website for discovering and comparing boarding houses. Visitors can browse listings without signing in, search by location and budget, view property details, and open map locations when accurate coordinates are available. Renter accounts can submit rental applications, owners can manage only their own property listings and review applications, and administrators can monitor and moderate listings.

## Technology

- PHP 8.2 or newer with `pdo_sqlite` and `sqlite3` enabled for the default SQLite setup (or `pdo_mysql` when using MySQL)
- Laravel 12
- Blade templates, HTML, CSS, and JavaScript
- SQLite by default (MySQL is also supported)
- Leaflet + OpenStreetMap for interactive maps

The project uses the compiled stylesheet in `public/css/style.css`, so Vite and Node.js are not required for the normal local setup.

## Local setup (Windows PowerShell)

Open PowerShell in the folder that contains the `artisan` file, then run:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

If `database/database.sqlite` does not exist, create an empty file before running migrations:

```powershell
New-Item -ItemType File -Path .\database\database.sqlite
```

If PowerShell says that the file already exists, continue with the setup. The included `.env.example` uses file-based sessions and cache to avoid requiring database-backed session/cache tables just to open the site. When updating an older local copy, your existing `.env` is not overwritten; make sure it contains `SESSION_DRIVER=file` and `CACHE_STORE=file` unless you have already created the matching database tables.

### PHP version on this computer

If your Windows computer has PHP 8.4 installed in `C:\php84` but `php -v` still shows an older version, activate PHP 8.4 for the current PowerShell window:

```powershell
$env:Path = "C:\php84;" + $env:Path
php -v
```

Then run the Composer and Artisan commands in the project folder.

## Demo accounts

The seeder creates these local demonstration accounts:

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@example.com` | `password` |
| Renter | `user@example.com` | `password` |
| Boarding house owner (pre-approved) | `owner@example.com` | `Owner12345!` |

Change the demo administrator and owner credentials in your local `.env` before using real property information:

```env
DEMO_ADMIN_EMAIL=your-admin-email@example.com
DEMO_ADMIN_PASSWORD=use-a-strong-password-here
DEMO_OWNER_EMAIL=your-owner-email@example.com
DEMO_OWNER_PASSWORD=use-a-strong-owner-password
```

Then run `php artisan db:seed` if you want to create the configured demo administrator. The seeder does not duplicate the sample accounts or sample listings when it is run again. The administrator password is set only when that account is first created; re-running `db:seed` does **not** change the password of an existing administrator. To change it later, use `php artisan tinker` and run `User::where('email', 'your-admin-email@example.com')->first()->update(['password' => 'new-strong-password']);`.

## Main features

### Public visitor pages

- Homepage with a Find a Place link and featured listings
- Boarding house directory limited to San Pablo, Calauan, Los Baños, and Bay
- Keyword, municipality, barangay, room type, price, available-slot, and sorting filters
- Paginated listing results
- Interactive map with a highlighted PUP Calauan Campus reference marker and matching boarding-house pins
- Property detail page with photos, amenities, inclusions, house rules, ratings/reviews, and owner contact information
- The rating of a listing is the average of the renter reviews
- Open map directions in Google Maps

### Renter accounts

- Register as a renter/student; the new account is logged in automatically
- Submit a rental application with name, contact number, preferred move-in date, and optional message
- Track pending, approved, rejected, cancelled, and vacated applications
- Cancel a pending application, or leave an approved one (the slot goes back to the property)
- Write one review per property after the owner approved the application (writing again updates it)

### Boarding house owner accounts

- Register as a boarding house owner with a contact number; the account stays **pending** until an administrator approves it, and only approved owners can open the owner dashboard, add listings, or answer applications
- Owner dashboard showing only the owner’s own listings
- Create, edit, and archive only properties linked to the signed-in owner account (archived listings are hidden from the public but applications, messages, reviews, and photos are kept; pending applications are rejected)
- Upload and remove property photos
- Review rental applications and approve or reject them
- Available slots decrease only when an application is approved; pending applications do not reserve a slot
- Mark an approved tenant as vacated, or the renter cancels, and the slot is returned

### Administrator pages

- Admin login and dashboard summaries
- Approve or reject new owner accounts from the dashboard
- Search and review listings across the system
- Edit or archive listing information and photos for moderation (municipality and barangay use the same fields as the owner form); restore archived listings
- See all rental applications (filter by status) and read their conversations in read-only mode; administrators cannot send messages or mark messages as read
- Users page: search accounts, approve owners, and disable or enable accounts (disabled users are logged out and cannot log in; administrators cannot be disabled here)
- The rating is calculated from renter reviews, so it cannot be typed in manually
- Admin accounts cannot register through the public registration form

Only administrators (`role = admin`) can access `/admin`, and approved owners can manage only their own listings under `/owner`. Roles are stored only in the `users.role` column. Public visitors can browse without signing in.

## Email verification (optional)

By default, new accounts are marked verified automatically so the system works offline for demos. To require email verification, set `REQUIRE_EMAIL_VERIFICATION=true` in `.env` **and** configure a real mail driver (`MAIL_MAILER`, `MAIL_HOST`, ...). With the default `MAIL_MAILER=log`, verification emails are only written to `storage/logs/laravel.log`. Until the email is verified, users are sent to a "Verify your email" page. Administrators are exempt.

## Geographic coverage and campus reference

The public directory is limited to San Pablo, Calauan, Los Baños, and Bay in Laguna. The map prominently marks PUP Calauan Campus in Barangay Kanluran as a geographic reference point; this is not a boarding-house location. The campus address is listed by PUP at https://www.pup.edu.ph/calauan/contactinfo. The map coordinate reference is 14.14810195, 121.3119607, as listed in the EDCOM II campus dataset: https://edcom2.gov.ph/media/2025/01/11_ALMADEN-Economics-of-Satellite-Campuses.pdf.

## Property photos and maps

- Uploaded property photos are saved in `storage/app/public/listings`.
- `php artisan storage:link` creates the `public/storage` link needed to display uploaded photos.
- The seed file `database/seeders/listings.json` uses remote sample photo URLs. Those sample photos require an internet connection and are for demonstration only.
- OpenStreetMap tiles and Leaflet are loaded from public CDNs, so the interactive map also requires an internet connection.
- Do not publish a property's exact map pin, personal details, or photos without the owner's permission. Verify all prices, room availability, amenities, and contact details before presenting a listing as real.

## Using MySQL instead of SQLite

1. Create a database in phpMyAdmin, for example `boarding_finder`.
2. Update the database section of `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=boarding_finder
DB_USERNAME=root
DB_PASSWORD=
```

3. Run migrations and sample data on a fresh database:

```powershell
php artisan migrate --seed
```

Do not run `migrate:fresh` on a database containing data you need to keep; it drops existing tables.

## Useful commands

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
php artisan route:list
php artisan test
php artisan serve
```

## Important project files

- `routes/web.php` — public, authentication, and admin routes
- `app/Http/Controllers/` — homepage, listing, authentication, and admin logic
- `app/Http/Middleware/` — role access (`EnsureAdmin`, `EnsureOwner`), disabled accounts (`EnsureAccountActive`), and optional email verification (`EnsureEmailVerifiedWhenRequired`)
- `app/Models/Listing.php` — the shared coverage rules (`inCoverage`, `inMunicipality`), archive, and rating calculation
- `app/Models/` — users, listings, images, and reviews
- `database/migrations/` — database structure
- `database/seeders/` — demo accounts and sample boarding houses
- `resources/views/` — Blade pages
- `public/css/style.css` — website styles

## Testing

Run the feature tests with:

```powershell
php artisan test
```

The tests cover public browsing, listing filters, administrator and owner access control, listing management, and rental applications.

> **Demo-data note:** All seeded properties, owner contact details, ratings, and reviews are fictional demonstration data. Replace them with information gathered and verified with real property owners before any real-world use.
