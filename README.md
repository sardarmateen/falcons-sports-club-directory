# Falcons Sports Club Directory

A small Laravel + MySQL directory of club sections (teams, coaches, facilities) with
reviews, ratings and a searchable, filterable dashboard.
**All data is generated sample data** (no real people or places). Seeded rows are flagged
`is_sample_data = 1`.

- Task 1: schema, seeder and the first listings page
- Task 2: reviews and ratings, search, category filter, sort by rating, pagination, review form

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

On Windows PowerShell, use `copy .env.example .env` instead of `cp .env.example .env`.

Create an empty MySQL database (phpMyAdmin or terminal):

```sql
CREATE DATABASE falcons_directory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Edit `.env` (the default is sqlite, so these lines must be changed to MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=falcons_directory
DB_USERNAME=root
DB_PASSWORD=
```

Then create the tables, fill them with sample data and run the app:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 .

- `migrate` only creates the empty tables.
- `migrate --seed` also runs the seeders: 3 categories, 24 listings, 8 sample users and 60 reviews.
- To reset everything: `php artisan migrate:fresh --seed`

## Features

- **Dashboard (`/`)**: search by name, filter by category, sort (name, rating high to low,
  rating low to high), 9 results per page. The filters stay in the URL, so page links keep them.
- **Listing page (`/listings/{slug}`)**: details, average rating, all reviews, and a review form.
- **Review form**: name, email, rating (1 to 5), optional comment. One review per email per listing.

## How the rating sort works

The average rating and review count are calculated by the database in the same query as the
listings, using `withAvg('reviews', 'rating')` and `withCount('reviews')`. They come back as
`reviews_avg_rating` and `reviews_count`, and the sort uses `orderBy` on that value. There is no
loop and no query per listing. Listings with no reviews always appear last when sorting by rating.

## What is in this repo (custom files)

| File | Purpose |
|------|---------|
| `database/migrations/*_create_categories_table.php` | `categories` table (name, slug) |
| `database/migrations/*_create_listings_table.php` | `listings` table, FK `category_id` -> `categories.id` |
| `database/migrations/*_create_reviews_table.php` | `reviews` table, FKs to `listings` and `users`, rating, comment, unique (listing, user) |
| `database/seeders/CategorySeeder.php` | Teams, Coaches, Facilities |
| `database/seeders/ListingSeeder.php` | 24 generated sample listings |
| `database/seeders/UserSeeder.php` | 8 sample users (`member1@example.test` ...) |
| `database/seeders/ReviewSeeder.php` | 60 generated sample reviews (some listings have none on purpose) |
| `app/Models/Category.php`, `Listing.php`, `Review.php` | Eloquent models and relations |
| `app/Http/Controllers/ListingController.php` | Dashboard query and listing page |
| `app/Http/Controllers/ReviewController.php` | Validates and saves a review |
| `resources/views/layouts/app.blade.php` | Shared layout and CSS (mobile friendly) |
| `resources/views/listings/index.blade.php` | Dashboard page |
| `resources/views/listings/show.blade.php` | Listing page with reviews and form |
| `routes/web.php` | The three routes |

## Schema

**categories**: id, name (unique), slug (unique), timestamps
**listings**: id, category_id (FK, cascade), name, slug (unique), short_description, description, location, is_sample_data, timestamps
**reviews**: id, listing_id (FK, cascade), user_id (FK, cascade), rating (1 to 5, CHECK constraint), comment (required, max 500), is_sample_data, timestamps, unique (listing_id, user_id)

The rating rule is enforced twice: by form validation (`between:1,5`, friendly error on the form) and by a
database CHECK constraint (`reviews_rating_between_1_and_5`), so it also holds for writes outside the form.
The comment is required in both places (validation `required`, and the column is NOT NULL).
The CHECK constraint needs MySQL 8.0.16+ or MariaDB 10.2+ (older MySQL accepts but ignores it).

## Test checklist: review submission

Run `php artisan migrate:fresh --seed`, then open any listing page.

- [ ] Valid review (name, email, rating 1 to 5, comment): saved, success message shown, review appears in the list, average and count update.
- [ ] No rating: error shown under the rating field, nothing saved.
- [ ] Rating 0, 6 or text (change the value in the browser tools): "rating must be between 1 and 5" error, nothing saved.
- [ ] Empty comment: error shown under the comment field, nothing saved.
- [ ] Comment longer than 500 characters: error shown, nothing saved.
- [ ] Invalid email (for example `abc`): error shown, nothing saved.
- [ ] Same email twice on the same listing: "already reviewed" error, count does not change.
- [ ] Same email on a different listing: accepted.
- [ ] After an error, the typed name, email, rating and comment are still in the form.
- [ ] Database check: in `php artisan tinker`, `App\Models\Review::create(['listing_id'=>1,'user_id'=>1,'rating'=>9,'comment'=>'x'])` fails with a constraint error (MySQL 8.0.16+).

## Known limits

- There is no login yet. A reviewer is identified by email, and the email is not verified.
  A user row is created the first time an email is used.

## Checklist

- [x] Task 1: migrations, seeder (24 sample listings), listings page, README
- [x] Task 2: reviews table, sample reviews, search, category filter, rating sort, pagination, review form
- [ ] Task 3: deployment, test checklist and handover
