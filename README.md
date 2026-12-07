# Advance IMS

Standalone Laravel inventory requisition and return management. Supports approvals, local issuing, GRN/scrap processing, purchase order tracking, organization permissions, and reports.

## Item master files

Open **Master Files → Item Masters** in the sidebar:

1. Create **Categories** for organizing items.
2. Create **Units**, such as PCS (Piece), PACK (Pack), or KG (Kilogram), and specify whether fractional quantities are allowed. Configure conversions here by selecting another unit and entering the quantities on both sides: **1 PACK = 12 PCS**, **1000 M = 1 KM**, or any other positive quantity ratio.
3. Create **Items** by selecting a category and a unit from the searchable dropdowns. Search by code or name. Items use the shared unit definitions; conversion rates are not entered on item forms.

Each unit can optionally define one conversion relationship to another existing unit. Both quantities are stored with up to six decimal places, preserving ratios such as 3 units = 1 other unit without rounding them into a single rate. Self-references, circular conversion chains, and nonpositive quantities are rejected. Search, category/status filters, and active/inactive records are supported. Categories or units used by active items, and units referenced by active conversions, cannot be deactivated.

Access is controlled by the `view-items`/`manage-items`, `view-item-categories`/`manage-item-categories`, and `view-units`/`manage-units` permissions. Full-access users can manage all three. Assign other access through role permissions.

Item master records remain separate from the existing requisition and return forms. Inventory opening balances and enquiry are available as described below; issuing, returns, purchasing, adjustments, and transfers are not connected to these balances yet.

## Locations and manual opening stock

Use the **Inventory** sidebar:

1. **Locations:** Main Store (`MAIN`) and Used Items (`USED`) are created by migration. Add additional stores or used-item locations with unique codes. The main store stays active, and locations holding stock cannot be deactivated.
2. **Opening Stock:** Enter an opening date, optional reference/notes, and item/location lines. Each line has an entered unit, quantity, cost **per entered unit**, and FIFO layer date. Add separate lines for different costs or receipt dates, including multiple layers for one item/location. FIFO dates cannot be later than the opening date.
3. **Save Draft & Review:** Saving a draft calculates and displays quantities and costs in the item's selected stock unit without changing stock. For example, 2 PACK at 1,200/PACK with 1 PACK = 12 PCS creates a reviewed quantity of 24 PCS, unit cost 100/PCS, and total value 2,400.
4. **Post Opening Stock:** Posting atomically creates movement records, FIFO layers, and balances per item/location. An item/location can have only one unreversed posted opening; include all its initial layers in the same document. Duplicate posting does not create duplicate stock.
5. **Stock Enquiry:** Filter stock balances and valuation, remaining FIFO layers (oldest layer date first), and dated movement history by item/location. Values come from saved extended costs rather than multiplying rounded unit costs.

Posted documents are immutable. To correct an opening, provide a reason and reverse it while every layer remains unconsumed, then create a replacement opening. Reversal retains the original document, negative movements, user and timestamp; it cannot be repeated to remove stock twice. Layer values and source unit conversion definitions are saved for traceability. An item's stock unit and unit conversion definitions used by posted inventory cannot be changed; create a new unit for a different definition. If definitions change while a draft is pending, edit/save the draft again to review its new converted quantities before posting.

Stock quantities use six decimal places, entered costs and extended values use eight, and calculated stock-unit costs use ten. Conversions use exact rational arithmetic in `brick/math`; quantities that cannot be represented exactly at stock precision are rejected. Whole-unit settings are enforced for both entered and converted quantities.

Permissions are `view-locations`, `manage-locations`, `view-opening-stock`, `manage-opening-stock`, `post-opening-stock`, `reverse-opening-stock`, and `view-stock`. Full-access users can perform all actions. Draft clerks do not automatically get posting/reversal rights. No purchasing GRNs, vendor connections, reservations, stock adjustments, location transfers, or FIFO issues are introduced in this phase.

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

The existing requisition forms still use manual item/location entry. Issuing and return processing save to the local database; external API connectors and GL accounts are removed. Reports summarize recorded transactions, rather than live warehouse stock.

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
