# Advance IMS

Standalone Laravel inventory requisition and return management. Supports approvals, local issuing, GRN/scrap processing, purchase order tracking, organization permissions, and reports.

## Local setup

Requires PHP 8.2+ with `pdo_mysql`, Composer, Node.js, and MySQL or MariaDB. Start the database server first.

Create an empty `advance_ims` database and an application user with privileges on that database. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. The project's default connection is `mysql`. XAMPP's MariaDB server is compatible with this connection.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
# Set the database credentials in .env before continuing.
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [localhost:8000](http://localhost:8000). Local demo login: admin@lanmic.com / password.

Items, locations, and unit prices are entered manually. Issuing and return processing save to the local database; external API connectors and GL accounts are removed. Reports summarize recorded transactions, rather than live warehouse stock.

## Validation

Run `php artisan test` for the SQLite regression suite and `npm run build` for frontend assets. To test MySQL, create a separate `advance_ims_testing` database, grant the application user access, then run:

```powershell
php vendor/phpunit/phpunit/phpunit --configuration phpunit.mysql.xml
```

The MySQL tests reset the dedicated test database. Bootstrap Sass may emit upstream deprecation warnings.

## SQL database file

`database/mysql/advance_ims_schema.sql` contains the schema and migration history, with no application data or credentials. As an alternative to migrations, import it into an **empty** MySQL database using phpMyAdmin or the MySQL client, then run `php artisan db:seed`. For normal installation, the migration command above creates the same structure.

## Existing installations

Back up the database before running `php artisan migrate`. The integration-removal migration removes GL account data and columns, and retains the previous item catalogue in the local `items` table. Historical migrations remain for upgrade compatibility.
