# Cometra Travel

Cometra Travel is a Laravel 7 application for browsing travel packages, managing bookings, and administering package galleries and transactions.

## Requirements

- PHP 7.4 (recommended for the locked Laravel 7 dependencies)
- Composer
- MySQL with the `pdo_mysql` PHP extension
- Node.js and npm only if you need to rebuild frontend assets

## Local setup

1. Install PHP and Composer dependencies:

   ```sh
   composer install
   ```

2. Create the local environment file if it does not already exist, then set the database credentials in `.env`:

   ```sh
   cp .env.example .env
   ```

3. Generate an application key and prepare the database:

   ```sh
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

4. Start the development server:

   ```sh
   php artisan serve
   ```

   Open the URL printed by Artisan (usually `http://127.0.0.1:8000`).

When running behind a reverse proxy, set `TRUSTED_PROXIES` to the proxy IP
addresses so Laravel can use the forwarded host and scheme. For a private
Codespaces preview with dynamic proxy addresses, `TRUSTED_PROXIES=*` is
convenient for development only; use explicit proxy addresses in production.

The application stores uploaded gallery images on Laravel's public disk. `storage:link` makes those images accessible from the website. Ensure the `storage` and `bootstrap/cache` directories are writable by the PHP process.

## Frontend assets

The frontend assets are already present in `public/`. To rebuild them after changing source assets:

```sh
npm install
npm run dev
```

## Tests

Run the PHPUnit suite with:

```sh
vendor/bin/phpunit
```
