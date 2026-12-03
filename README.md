# BoardingFinder — Local Boarding House Locator System

BoardingFinder is a Laravel-based website for discovering and comparing boarding houses. Visitors can browse listings without signing in, search by location and budget, view property details, and open map locations when accurate coordinates are available. An administrator can maintain listings and property photos.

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
| Regular account | `user@example.com` | `password` |

Change the demo administrator credentials in your local `.env` before using real property information:

## Demo accounts

The database seeder creates a local administrator account using credentials configured in your own `.env` file.

Before running `php artisan migrate --seed`, add these variables to your local `.env` file:

```env
DEMO_ADMIN_EMAIL=your-admin-email@example.com
DEMO_ADMIN_PASSWORD=your-strong-password
DEMO_USER_EMAIL=your-user-email@example.com
DEMO_USER_PASSWORD=your-other-strong-password

Then run `php artisan db:seed` if you want to create the configured demo administrator. The seeder does not duplicate the sample accounts or sample listings when it is run again. Re-running `db:seed` resets the configured demo administrator password to the value in `.env`.

## Main features

### Public visitor pages

- Homepage with search and featured listings
- Boarding house directory with keyword, location, room type, price, available-slot, and sorting filters
- Paginated listing results
- Interactive map showing matching listings that have verified latitude/longitude values
- Property detail page with photos, amenities, inclusions, house rules, ratings/reviews, and owner contact information
- Open map directions in Google Maps

### Administrator pages

- Admin login
- Dashboard with listing, slot, full-property, and average-price summaries
- Search and pagination for property listings
- Add, edit, and delete boarding house listings
- Upload and remove property photos
- Optional map coordinates; the system does not guess a map location when coordinates are missing

Only users with `is_admin = true` can access the `/admin` pages. Public visitors do not need an account to browse.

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
- `app/Http/Middleware/EnsureAdmin.php` — administrator-only access control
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

The tests cover public browsing, listing filters, administrator access control, and creating a listing.

> **Demo-data note:** All seeded properties, owner contact details, ratings, and reviews are fictional demonstration data. Replace them with information gathered and verified with real property owners before any real-world use.
