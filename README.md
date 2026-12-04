# Falcons Sports Club Directory

A small Laravel + MySQL directory of club sections (teams, coaches, facilities).
**All data is generated sample data** (no real people or places). Rows are flagged
`is_sample_data = 1` in the `listings` table.

This is Task 1 of 3: schema, seeder and the first listings page.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8 (or MariaDB 10.6+) with phpMyAdmin or MySQL Workbench
- Git

## Setup on a fresh machine

```bash
git clone <your-repo-url> falcons-sports-club-directory
cd falcons-sports-club-directory
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database (phpMyAdmin or terminal):

```sql
CREATE DATABASE falcons_directory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Edit `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=falcons_directory
DB_USERNAME=root
DB_PASSWORD=
```

Then migrate, seed and run:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 .

To reset everything: `php artisan migrate:fresh --seed`

## What is in this repo (custom files)

| File | Purpose |
|------|---------|
| `database/migrations/*_create_categories_table.php` | `categories` table (name, slug) |
| `database/migrations/*_create_listings_table.php` | `listings` table with FK `category_id` -> `categories.id` |
| `database/seeders/CategorySeeder.php` | Teams, Coaches, Facilities |
| `database/seeders/ListingSeeder.php` | 24 generated sample listings |
| `app/Models/Category.php`, `Listing.php` | Eloquent models and relations |
| `app/Http/Controllers/ListingController.php` | Loads listings with their category |
| `resources/views/listings/index.blade.php` | Styled, mobile-friendly listings page |
| `routes/web.php` | `/` -> listings page |

## Schema

**categories**: id, name (unique), slug (unique), timestamps
**listings**: id, category_id (FK, cascade on delete), name, slug (unique), short_description, description, location, is_sample_data, timestamps

## Task 1 checklist

- [x] Migrations create `categories` and `listings`
- [x] Seeder creates 24 sample listings, flagged as sample data
- [x] Listings page reads from the database and shows name, category, short description
- [x] Page is styled and readable on a phone
- [ ] Reviews, users, search and filters (Task 2)
- [ ] Deployment, test checklist and handover (Task 3)

## Notes

- The seeder uses `updateOrCreate` on `slug`, so running `db:seed` twice does not duplicate rows.
- `Listing::with('category')` avoids one query per listing.
