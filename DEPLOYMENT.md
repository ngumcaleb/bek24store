# Deployment

## Runtime requirements

- PHP 8.2 or newer with PDO MySQL, OpenSSL, Fileinfo, DOM, and XML extensions.
- Composer 2.
- MySQL 8.0 or a compatible MySQL server.
- Node.js 20 or newer and npm, required only to build frontend assets.
- A Cloudflare R2 bucket with S3 credentials and a public bucket URL or custom domain for product images.

Point the web server document root at this project's `public` directory. Keep `.env`, `vendor`, `storage`, and the rest of the application outside the public document root. Give PHP write access to `storage` and `bootstrap/cache`; enable HTTPS.

## First deployment

1. Configure the host's environment variables from `.env.production.example`. Keep production secrets in the host's secret manager or environment settings; do not commit `.env`.
2. Generate an application key with `php artisan key:generate --show`, then store it as `APP_KEY` in the host's environment. Keep that key stable after deployment.
3. Install PHP dependencies with `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction`.
4. Install frontend dependencies and build assets with `npm ci` and `npm run build`.
5. Run `php artisan migrate --force` against the production MySQL database.
6. Create or update the administrator with `php artisan db:seed --class="Database\\Seeders\\AdminUserSeeder" --force`. Set a unique `ADMIN_EMAIL` and strong `ADMIN_PASSWORD` first. This seeder creates only the admin account; it does not add sample products.
7. Cache production configuration and routes with `php artisan optimize`.

The R2 bucket and public URL must match. Product uploads go directly to R2, and the storefront loads the images from `R2_PUBLIC_URL`.

## Updates

Deploy the new code and `public/build` assets, run `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction`, then run `php artisan migrate --force` and `php artisan optimize`. Restart long-running PHP or queue processes after releases. The current storefront does not require a queue worker for its normal requests.
