# Advance IMS

Standalone Laravel inventory requisition and return management. Supports approvals, local issuing, GRN/scrap processing, purchase order tracking, organization permissions, and reports.

## Local setup

Requires PHP 8.2+, Composer, and Node.js.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite -ErrorAction SilentlyContinue
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [localhost:8000](http://localhost:8000). Local demo login: admin@lanmic.com / password.

Items, locations, and unit prices are entered manually. Issuing and return processing save to the local database; external API connectors and GL accounts are removed. Reports summarize recorded transactions, rather than live warehouse stock.

## Validation

Run `php artisan test` and `npm run build`. Bootstrap Sass may emit upstream deprecation warnings.

## Existing installations

Back up the database before running `php artisan migrate`. The integration-removal migration removes GL account data and columns, and retains the previous item catalogue in the local `items` table. Historical migrations remain for upgrade compatibility.
