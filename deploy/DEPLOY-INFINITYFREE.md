# Deploying to InfinityFree (free PHP host, no card)

The host gives PHP, MySQL, phpMyAdmin and FTP, but **no SSH and no Composer**. So:
the code and `vendor/` are uploaded by FTP, and the database is imported as an SQL file.
The same steps work on other free PHP hosts that offer MySQL.

## 1. Prepare on your own machine

1. Install only production packages and optimise:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
2. Clear cached config so local settings are not baked in:
   ```bash
   php artisan config:clear
   php artisan view:clear
   ```
3. Make a database file with the schema and the sample data:
   ```bash
   php artisan migrate:fresh --seed
   ```
   Then in phpMyAdmin (local): select `falcons_directory`, **Export**, method **Quick**, format **SQL**.
   Keep the downloaded `falcons_directory.sql`.
4. Copy your local `APP_KEY` from `.env` (the line starting `base64:`).

## 2. Create the account and database

1. Sign up at infinityfree.com and create a hosting account with a free subdomain.
2. In the control panel open **MySQL Databases** and create a database.
   Note the **host** (like `sql123.infinityfree.com`), **database name**, **username** and **password**.
3. Laravel needs PHP 8.2 or newer. The free plan has no PHP version selector, so confirm by opening the site (it ran fine on this host).
4. Open **phpMyAdmin** for that database, **Import**, and choose `falcons_directory.sql`.
   You should see the tables `categories`, `listings`, `reviews`, `users`, `migrations` and others.

## 3. Upload the files (FTP, or zip + Online File Manager)

If FTP is refused (error `530`), zip the project on your machine with `tar -a -c -f ..\app.zip app bootstrap config database public resources routes storage artisan composer.json composer.lock` and `tar -a -c -f ..\vendor.zip vendor`, then in the control panel's Online File Manager open `htdocs` and use **Upload & Unzip** for each zip. Create `.htaccess` and `.env` with **New File**.


1. In the control panel read the FTP host, username and password. Use FileZilla.
2. Upload the whole project into the `htdocs` folder, including `vendor/`
   (this is many files and takes a while). Do **not** upload `.git`, `node_modules` or your local `.env`.
3. Copy `deploy/root.htaccess` into `htdocs/` and rename it to `.htaccess`.
4. Copy `deploy/env.production.example` into `htdocs/`, rename it to `.env`
   and fill in the real values (APP_KEY, APP_URL, DB_*).
5. Make sure `storage/` and `bootstrap/cache/` are writable (permissions 755, or 775 if errors appear).

## 4. Check

- Open the site URL in a private window. The dashboard should show 24 results.
- Open a listing, post a review, try a search and a filter.
- Open `/this-page-does-not-exist`. You should see a plain 404 page, **not** a stack trace
  (if you see a stack trace, `APP_DEBUG` is still `true`).

## Common problems

| Problem | Cause and fix |
|---------|---------------|
| 500 error, blank page | Wrong or missing `.env`, missing `APP_KEY`, or `storage/` not writable. Check `storage/logs/laravel.log`. |
| "Class not found" or vendor errors | `vendor/` upload incomplete. Upload again. |
| Database connection refused | `DB_HOST` is the host from the panel (not `127.0.0.1`), and the user and password match the panel. |
| Page shows the folder listing or the wrong page | `.htaccess` missing or not renamed. |
| CSS or links point to localhost | `APP_URL` in `.env` is wrong. |
| Import error about `CHECK` | The host database is too old. Remove the `CONSTRAINT ... CHECK` line from the SQL and note it under known limits. |
