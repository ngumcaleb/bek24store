# BEK24Store

BEK24Store is a single-brand technology shop built with Laravel 12, Blade, and MySQL. The public storefront helps customers browse a curated product catalogue and contact the shop on WhatsApp. The admin area manages products and categories. Featured products supply the homepage hero carousel. Product images can be uploaded in JPG, PNG, or WebP format and are stored in Cloudflare R2. Cart, checkout, payments, and multi-vendor listings are not part of this first version.

## Run locally

1. Create a MySQL database named `eshops` (or set another name in `.env`).
2. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
3. Set `SHOP_WHATSAPP_NUMBER` to the shop's international phone number with digits only, without `+` or spaces.
4. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` for the admin account.
5. Run `php artisan migrate --seed` to create the schema and starter catalogue/admin account.
6. Start the app with `php artisan serve` and open the local address it prints.

## Cloudflare R2

The `.env` files contain sample R2 settings. Replace the `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, and `R2_ENDPOINT` values with your bucket credentials and account endpoint. Set `R2_PUBLIC_URL` to the public bucket URL or your R2 custom domain. The bucket must have public read access for product images to display. The S3-compatible R2 endpoint uses region `auto`.

The current local `.env` uses the `eshops` MySQL database and has a development admin password. Change it before sharing or deploying the app, then run `php artisan db:seed` to update the seeded admin account.

See [DEPLOYMENT.md](DEPLOYMENT.md) for production runtime requirements, environment values, asset builds, migrations, and admin account setup.

## Main areas

- `routes/web.php` — public and admin routes
- `app/Http/Controllers/ShopController.php` — storefront and product pages
- `app/Http/Controllers/Admin` — dashboard, product, and category management
- `app/Models` — catalogue models and relations
- `database/migrations` — MySQL schema
- `database/seeders/DatabaseSeeder.php` — starter categories, sample products, and admin account
- `resources/views/shop` — public Blade pages and product card
- `resources/views/admin` — admin Blade pages
- `resources/views/layouts` — shared public and admin layouts
- `public/css/bek24store.css` — storefront and dashboard styling
