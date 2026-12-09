# Falcons Sports Club Directory

A small online directory of a sports club's **teams, coaches and facilities**, with member
**reviews and ratings** and a **searchable, filterable, paginated dashboard**.
Built with Laravel and MySQL for Falcons Sports Club.

**All data is generated sample data.** No real people, teams or places. Seeded rows are flagged
`is_sample_data = 1`.

| | |
|---|---|
| Live site | https://falconsclub26.nfy.fyi |
| Demo video (2 to 3 minutes) | https://youtu.be/pugpoMCcpC8 |
| Repository | https://github.com/sardarmateen/falcons-sports-club-directory |

---

## 1. What it does

- **Dashboard (`/`)**: search by name, filter by category, sort by name or rating, 9 results per page.
  The search, filter, sort and page number all live in the URL, so a link can be shared or bookmarked.
- **Listing page (`/listings/{slug}`)**: details, average rating, all reviews and a review form.
- **Review form**: name, email, rating 1 to 5 and a comment. All fields are required.
  One review per email per listing.

### How the rating sort works
The average rating and review count are calculated by the database in the same query as the listings,
using `withAvg('reviews', 'rating')` and `withCount('reviews')` (returned as `reviews_avg_rating` and
`reviews_count`). Categories load with `with('category')`. There is no loop and no query per listing.
Listings with no reviews always come last when sorting by rating.

---

## 2. Schema

```mermaid
erDiagram
    CATEGORIES ||--o{ LISTINGS : "has many"
    LISTINGS ||--o{ REVIEWS : "has many"
    USERS ||--o{ REVIEWS : "writes"

    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
        timestamp created_at
        timestamp updated_at
    }
    LISTINGS {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        string short_description
        text description
        string location
        boolean is_sample_data
        timestamp created_at
        timestamp updated_at
    }
    REVIEWS {
        bigint id PK
        bigint listing_id FK
        bigint user_id FK
        tinyint rating "CHECK 1 to 5"
        string comment "NOT NULL, max 500"
        boolean is_sample_data
        timestamp created_at
        timestamp updated_at
    }
    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
```

- Deleting a category deletes its listings, and deleting a listing or a user deletes their reviews (`cascadeOnDelete`).
- `reviews` has a unique key on (`listing_id`, `user_id`): one review per user per listing.
- The rating rule is enforced twice: by form validation (`between:1,5`, with a friendly error)
  and by a database CHECK constraint `reviews_rating_between_1_and_5`, so it also holds for writes
  outside the form. The comment is required in both places (validation and `NOT NULL`).
- The CHECK constraint needs MySQL 8.0.16+ or MariaDB 10.2+ (older MySQL accepts it but ignores it).

---

## 3. Setup on a fresh machine

Requirements: PHP 8.2+, Composer, MySQL 8 (or MariaDB 10.6+), Git.

```bash
git clone https://github.com/sardarmateen/falcons-sports-club-directory.git
cd falcons-sports-club-directory
composer install
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell use `copy .env.example .env` instead of `cp`.

Create an empty MySQL database:

```sql
CREATE DATABASE falcons_directory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Edit `.env` (the default is sqlite, so change it to MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=falcons_directory
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables, fill them with sample data and run the app:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 .

- `migrate` only creates the empty tables.
- `migrate --seed` also runs the seeders: 3 categories, 24 listings, 8 sample users and 60 reviews.
- Reset everything: `php artisan migrate:fresh --seed`.

---

## 4. How the code is organised

| File | Purpose |
|------|---------|
| `database/migrations/*_create_categories_table.php` | `categories` table |
| `database/migrations/*_create_listings_table.php` | `listings` table, FK to categories |
| `database/migrations/*_create_reviews_table.php` | `reviews` table, FKs, CHECK on rating, unique (listing, user) |
| `database/seeders/CategorySeeder.php` | Teams, Coaches, Facilities |
| `database/seeders/ListingSeeder.php` | 24 generated listings (10 teams, 8 coaches, 6 facilities) |
| `database/seeders/UserSeeder.php` | 8 sample users (`member1@example.test` ...) |
| `database/seeders/ReviewSeeder.php` | 60 generated reviews by a fixed pattern (some listings have none on purpose) |
| `app/Models/Category.php`, `Listing.php`, `Review.php` | Eloquent models and relations |
| `app/Http/Controllers/ListingController.php` | Dashboard query and listing page |
| `app/Http/Controllers/ReviewController.php` | Validates and saves a review |
| `resources/views/layouts/app.blade.php` | Shared layout and CSS (mobile friendly) |
| `resources/views/listings/index.blade.php` | Dashboard |
| `resources/views/listings/show.blade.php` | Listing page, reviews and form |
| `routes/web.php` | The three routes |
| `deploy/` | Files and steps for the free host (see section 6) |

Seeders use `updateOrCreate`, so running `db:seed` twice does not create duplicates.

---

## 5. Test checklist

Run on the **live site** (https://falconsclub26.nfy.fyi) with the seeded data loaded.
Items 1 to 24 were run on the live site on 9 Dec 2026 by Mateen Khaliq; item 25 can only run locally.
Any failing item must be fixed or listed under known limits. **Result: 25 of 25 PASS, no failing items.**

| # | What to do | Expected | Result | Notes |
|---|------------|----------|--------|-------|
| 1 | Open the home page in a private window | Dashboard loads, "24 results", 9 cards, no login asked | **PASS** | |
| 2 | Search `Cricket` | Only listings with "Cricket" in the name | **PASS** | |
| 3 | Search `zzzz` | "No listings match your search" message, no error | **PASS** | |
| 4 | Category = Coaches, search empty | 8 results | **PASS** | |
| 5 | Search `Falcons` and category = Teams | 10 results (both filters apply together) | **PASS** | |
| 6 | Search `Cricket` and category = Coaches | 0 results and the empty message | **PASS** | |
| 7 | Sort = Rating (high to low) | Highest average first, listings with no reviews last | **PASS** | |
| 8 | Sort = Rating (low to high) | Lowest average first, listings with no reviews last | **PASS** | |
| 9 | No filters, click Next, then Previous | Page 2 of 3, then back to page 1; Previous disabled on page 1, Next disabled on page 3 | **PASS** | |
| 10 | Apply a filter and sort, then click Next | Filter, sort and search stay in the URL and in the results | **PASS** | |
| 11 | Open `/?category=999` and `/?sort=bad` | Friendly notice, no crash or stack trace | **PASS** | |
| 12 | Open a listing page | Details, average rating, review list and the form | **PASS** | |
| 13 | Post a valid review (new email, rating 4, a comment) | Success message, review in the list, average and count updated | **PASS** | Test review "Test Mateen" was created on the live site |
| 14 | Submit with no rating | Error under the rating field, nothing saved | **PASS** | |
| 15 | Change the rating value to 0 or 6 in the browser tools and submit | "between 1 and 5" error, nothing saved | **PASS** | |
| 16 | Submit with an empty comment | Error under the comment field, nothing saved | **PASS** | |
| 17 | Submit a comment over 500 characters | Error shown, nothing saved | **PASS** | |
| 18 | Submit with email `abc` | Error under the email field, nothing saved | **PASS** | |
| 19 | Post a second review on the same listing with the same email | "already reviewed" error, count unchanged | **PASS** | |
| 20 | Post a review on a different listing with the same email | Accepted | **PASS** | |
| 21 | After any error, look at the form | Typed name, email, rating and comment are still filled in | **PASS** | |
| 22 | Open the site at phone width (about 375 px) | One column, readable, no sideways scrolling | **PASS** | |
| 23 | Open `/this-page-does-not-exist` | Plain 404 page, no stack trace or file paths (APP_DEBUG is false) | **PASS** | |
| 24 | Read the top of the dashboard | "Sample data" notice is visible | **PASS** | |
| 25 | **Local only:** in `php artisan tinker`, create a review with rating 9 | The database rejects the row with `Integrity constraint violation ... reviews_rating_between_1_and_5` (this is the correct behaviour; a free host has no tinker) | **PASS** | Run on the local machine, not on the live site |

---

## 6. Deployment (free host, no card)

The live site runs on a free PHP host (InfinityFree). It has no SSH and no Composer, so `vendor/` is
uploaded as a zip and the database is imported from an SQL export. FTP can be used the same way; in this
project FTP login was refused by the host, so the host's Online File Manager ("Upload & Unzip") was used instead.

- Step by step: [`deploy/DEPLOY-INFINITYFREE.md`](deploy/DEPLOY-INFINITYFREE.md)
- Root `.htaccess` that routes requests into `public/`: [`deploy/root.htaccess`](deploy/root.htaccess)
- Production `.env` template: [`deploy/env.production.example`](deploy/env.production.example)

Production settings that matter: `APP_ENV=production`, `APP_DEBUG=false`, and
`SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` (no extra tables or workers needed).

---

## 7. Handover notes

- **Everything is reproducible.** `migrate:fresh --seed` rebuilds the full database and sample data.
- **To add a listing:** add it to `ListingSeeder` (or insert a row in `listings` with a valid `category_id`
  and a unique `slug`), then run `php artisan db:seed`.
- **To add a category:** add its name to `CategorySeeder`. It appears in the dashboard filter automatically.
- **To change the page size:** change `paginate(9)` in `ListingController`.
- **Test data on the live site:** the checklist created a few test reviews (for example "Test Mateen", `@example.test` emails, `is_sample_data = 0`). Delete them before using the database for anything else.
- **Data safety:** all seeded data is invented (`@example.test` emails). Rows created through the form
  have `is_sample_data = 0`; delete them before reusing the database for something else.
- **Secrets:** `.env` is never committed. The live `.env` holds the real database password.

### Known limits
- There is **no login yet**. A reviewer is identified by email, and the email is not verified.
  A user row is created the first time an email is used. Anyone can post a review using any email.
- No spam protection or rate limiting on the review form.
- Reviews cannot be edited or deleted from the site, and there is no admin screen for listings.
- Search is a simple "name contains" match (SQL `LIKE`), not full text.
- The rating CHECK constraint needs MySQL 8.0.16+ or MariaDB 10.2+.
- The free host can be slow, and has limits on database size and traffic.

### Ideas for next steps
Login and email verification, an admin screen, review editing and moderation, and full text search.
