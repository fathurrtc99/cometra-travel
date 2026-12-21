# Cometra Travel

Cometra Travel is a Laravel 7 application for browsing travel packages, making
bookings, and managing travel packages, galleries, and transactions.

## Requirements

- PHP 7.4.x is recommended (the Composer lock file targets PHP 7.4.33).
- Composer
- MySQL or MariaDB, with the `pdo_mysql` PHP extension enabled
- Node.js and npm are optional; the compiled frontend assets are already in
  `public/`.

Laravel also needs the PHP extensions `ctype`, `fileinfo`, `mbstring`,
`openssl`, `tokenizer`, and `xml`.

## Install and run

1. Clone the repository and enter the project directory:

   ```sh
   git clone https://github.com/fathurrtc99/cometra-travel.git
   cd cometra-travel
   ```

2. Install PHP dependencies:

   ```sh
   composer install
   ```

3. Create the local environment file and generate the Laravel application key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

4. Create a MySQL/MariaDB database. The example environment file uses a database
   named `laravel`:

   ```sh
   mysql -u root -p -e "CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

   Update `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`
   in `.env` to match your database.

5. Choose **one** database setup option:

   - For an empty database, create the tables with migrations:

     ```sh
     php artisan migrate
     ```

   - To load the bundled schema and sample records instead, import the SQL dump
     into an empty database:

     ```sh
     mysql -u root -p laravel < cometra.sql
     ```

     The dump contains table definitions and data; do not run migrations before
     importing it.

6. Link Laravel's public storage directory so uploaded gallery images can be
   served:

   ```sh
   php artisan storage:link
   ```

   Uploaded images are stored under `storage/app/public`. Make sure
   `storage/` and `bootstrap/cache/` are writable by the PHP process.

7. Start the development server:

   ```sh
   php artisan serve
   ```

   Open the URL printed by Artisan, usually `http://127.0.0.1:8000`.

### Running in GitHub Codespaces or behind a proxy

Set `APP_URL` in `.env` to the HTTPS URL for forwarded port 8000. Set
`TRUSTED_PROXIES` to the proxy IP addresses so Laravel can use the forwarded
host and scheme. For a private Codespaces development preview with dynamic
proxy addresses, `TRUSTED_PROXIES=*` can be used for development only; use
explicit proxy addresses in production.

Start the server on all interfaces:

```sh
php artisan serve --host=0.0.0.0 --port=8000
```

Open the forwarded port 8000 URL shown by Codespaces; `localhost` in your
computer's browser refers to your computer, not the Codespace.

## Create an admin account

Registering through the website creates a regular user. To create a local admin
account, run:

```sh
php artisan tinker
```

Then enter the following in Tinker, replacing the email and password:

```php
$admin = \App\User::create([
    'name' => 'Admin',
    'username' => 'admin',
    'email' => 'admin@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('replace-with-a-strong-password'),
]);
$admin->roles = 'ADMIN';
$admin->save();
```

Login accepts either the account email or username. The admin area is available
at `/admin`.

## Frontend assets

The compiled frontend assets are already present in `public/`. To rebuild them
after changing frontend source files:

```sh
npm install
npm run dev
```

## Tests

Run the PHPUnit suite with:

```sh
vendor/bin/phpunit
```

The test configuration uses an in-memory SQLite database.

## Troubleshooting

- `could not find driver`: enable/install `pdo_mysql` for the PHP binary running
  the application.
- `Connection refused`: start MySQL/MariaDB and verify the `DB_*` values in
  `.env`.
- Missing uploaded gallery images: ensure `php artisan storage:link` has been
  run and the image files exist under `storage/app/public`.
