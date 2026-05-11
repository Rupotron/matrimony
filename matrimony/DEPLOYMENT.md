# Bibaho Bondhon Deployment

## Server Requirements

- PHP 7.4 is recommended for this Laravel 7 project.
- MySQL or MariaDB.
- Apache with `mod_rewrite` enabled, or IIS with URL Rewrite.
- PHP extensions usually needed by this app: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`, `gd`.

## Upload Layout

Best setup:

- Upload the full project outside the public web root.
- Point the domain document root to the project's `public` folder.
- Keep `.env`, `vendor`, `storage`, and database dump files outside direct browser access.

If your hosting only gives `public_html`, put the contents of `public` into `public_html` and adjust `public_html/index.php` paths to the project folder.

## Production Environment

1. Copy `.env.production.example` to `.env` on the server.
2. Set these values:
   - `APP_URL`
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`
   - `MAIL_*`
3. Generate an app key if the server `.env` has no key:

```bash
php artisan key:generate --force
```

## Install And Optimize

Run these from the project root on the server:

```bash
composer install --no-dev --optimize-autoloader
php artisan storage:link
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
php artisan config:cache
php artisan view:cache
```

This project has a closure route, so do not use `php artisan route:cache` unless that route is refactored first.

## Database

Import the branded SQL dump into the production database:

```bash
mysql -u your_database_user -p your_database_name < software_matrimony22.sql
```

Use `matrimonial.sql` instead only if that is the dump you specifically want to restore.

## Writable Paths

Make these writable by the web server user:

```bash
storage
bootstrap/cache
public/uploads
```

## Final Checks

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` is the real HTTPS domain
- The domain opens the `public` folder, not the project root
- Logo loads from `public/uploads/all/bibaho-bondhon-logo.jpeg`
- Footer shows both Kolkata and Darjeeling locations
