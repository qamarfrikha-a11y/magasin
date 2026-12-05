# Sfax Market

A small online shop built with PHP, MySQL, Bootstrap, vanilla JavaScript and Fetch. PHP uses ordinary functions, prepared PDO statements and a simple MVC-style layout: routes, controllers, models and views are kept in separate folders.

## What is included

- Public catalogue with product search, category and promotion filters, sale-price limits, sorting and four-product pages.
- Customer registration and sign-in; passwords are stored with PHP `password_hash()`.
- A session basket with typed quantity editing, stock checks, toast messages and a JSON cart API.
- Checkout that creates an order, reserves stock in a database transaction and shows an order confirmation.
- Percentage discounts that change catalogue, basket, and checkout prices.
- Customer order history with cancellation of pending orders and automatic stock restoration.
- Admin pages to add, edit and delete products/categories, choose delivery dates, validate orders, or reject pending orders and restore stock.
- Product photos can use an external URL or a JPG, PNG or WebP upload up to 5 MB.
- PHPMailer SMTP confirmation emails configured through server environment variables.
- UML use-case and database diagrams in `docs/`.

## PHP code style

The app's PHP uses regular functions, `if` statements, `switch`, `foreach`, and prepared database queries. The generated `vendor/` folder contains PHPMailer and should not be edited. Password hashing, form-token checks, and database transactions are kept because they protect accounts and orders.

## Run locally with XAMPP

1. Copy the project folder into `C:\xampp\htdocs\sfax-market`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Open phpMyAdmin, select **Import**, and import `database.sql`. It creates the `sfax_market` database and sample catalogue.
4. If your MySQL connection is not the default, set the database environment variables used by `app/config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
5. In a terminal opened in the project folder, install PHPMailer and update an existing database if needed:

   ```text
   composer install
   php scripts\migrate.php
   ```

   The migration adds the discount percentage column and gives existing flagged offers a 10% discount.
6. In a terminal opened in the project folder, create the administrator. Replace the example password with your own:

   ```text
   C:\xampp\php\php.exe scripts\create_admin.php admin@example.com your-password
   ```

7. Configure SMTP for order-confirmation emails using environment variables: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_ENCRYPTION`, `MAIL_FROM`, and optionally `MAIL_FROM_NAME`. Use settings from your SMTP provider (a Mailtrap sandbox is suitable for a demo); do not put credentials in source files. If SMTP is missing or fails, the order remains validated and the admin sees the failure.
   When starting the built-in server from PowerShell, set the variables in that same terminal first, for example `$env:SMTP_HOST='sandbox.smtp.mailtrap.io'`; use the username and password from your own SMTP provider account. For XAMPP, set system environment variables and restart Apache.
8. Visit `http://localhost/sfax-market/public/`.
9. Sign in at **Sign in** using the admin email and password. A normal customer can register from the same page.

The PHP installation must have PDO MySQL enabled. Composer must be available to install PHPMailer.

## Demo account credentials

Use these accounts with the preconfigured local demo database:

- Client: `client@example.com` / `e79234eb41e74ab8bec357e586589a87!C1`
- Admin: `admin@example.com` / `52ef8817204d45b390860f779569010a!A1`

If you created a new administrator during setup, use the password you chose instead. These are demo credentials only; change or remove them before deploying the shop publicly.

## Order and promotion rules

- Admins enter a discount from 0% to 99%; a zero value means regular price. The demo offers are set to 10%.
- Checkout stores the sale price in the order and reserves the stock.
- Customers may cancel pending orders; admins may reject pending orders. Either action restores stock once. Validated orders cannot be cancelled from the customer page.
- Admins choose a delivery date when validating an order. The date appears in the customer's order history and is included in the SMTP confirmation email.

## Alternative local PHP server

With the MySQL database already running and configured, install dependencies and run this from the project directory:

```text
composer install
php scripts\migrate.php
php -S 127.0.0.1:8000 -t public public\router.php
```

Then open `http://127.0.0.1:8000/`. The command-line PHP needs the `pdo_mysql` extension enabled.

## Project map

```text
app/
  config.php             MySQL connection
  helpers.php            Small shared PHP helpers
  models/                Product, cart, user and order queries
  controllers/           Shop, account and admin actions
  services/               SMTP email service
  views/                 PHP templates
public/
  index.php              Front controller and simple route table
  router.php             Built-in PHP server API path router
  .htaccess              Apache API path rewrites
  assets/                CSS and JavaScript
database.sql             Database schema and sample products
scripts/migrate.php      Upgrade an existing database
composer.json            PHPMailer dependency
docs/                    UML use-case and database diagrams
scripts/create_admin.php CLI-only administrator setup
```

## API examples

- `GET /api/products?q=lamp&category=2&promotions=1` returns matching products as JSON.
- `GET /api/products/1` returns one available product.
- `GET /api/cart` returns the current session basket.
- `POST /api/cart` with `{"product_id": 1, "quantity": 1}` adds items.
- `PATCH /api/cart` with `{"product_id": 1, "quantity": 2}` changes a quantity.
- `DELETE /api/cart` with `{"product_id": 1}` removes an item.

Responses use a `data` field; errors use `error` and an appropriate HTTP status. Basket changes require the `X-CSRF-Token` header. The token is in the page's `csrf-token` meta tag.

The Apache `.htaccess` rewrite or the included PHP built-in-server router sends API paths through `public/index.php`. In XAMPP, make sure Apache's `mod_rewrite` module is enabled.

## Envoi d'emails (validation de commande)

1. Installer les dépendances : `composer install`
2. Copier `start.example.ps1` en `start.ps1` et renseigner ses identifiants SMTP
   (avec Gmail : mot de passe d'application, validation en 2 étapes requise).
3. Lancer : `.\start.ps1`