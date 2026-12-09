# Online Women's Tailoring & Fashion System

A small, server-rendered tailoring studio management application. Staff can maintain tailors, customers and garment orders; administrators can also manage team accounts. It uses only HTML5, CSS3, browser JavaScript, PHP, PDO and MySQL covered by the supplied course materials.

## Requirements

- XAMPP (Apache, PHP 8.0+ and MySQL/MariaDB), or equivalent
- PDO MySQL enabled in PHP
- MySQL 5.7+ or MariaDB 10.3+ (the schema uses `utf8mb4`, foreign keys and ENUM columns)

No Composer packages or JavaScript dependencies are required.

## Setup

1. Copy this folder under `C:\xampp\htdocs\`. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. In phpMyAdmin, import `schema.sql`, then import `seed.sql`; alternatively, from PowerShell in this folder run:

   ```powershell
   Get-Content .\schema.sql | & 'C:\xampp\mysql\bin\mysql.exe' -h 127.0.0.1 -P 3307 -u root -p
   Get-Content .\seed.sql | & 'C:\xampp\mysql\bin\mysql.exe' -h 127.0.0.1 -P 3307 -u root -p womens_tailoring
   ```

   Omit `-p` if your local MySQL `root` account has no password. If the PowerShell pipeline import fails, use phpMyAdmin's **Import** tab.
3. Default database connection in `config/database.php`: host `127.0.0.1`, port `3307`, database `womens_tailoring`, username `root`, and an empty password. Update the `DB_*` values in that file to match your local MySQL account before signing in. Do not use the example root account for a public/production deployment; configure a least-privilege database user and HTTPS.
4. Visit `http://localhost/ONLINE%20WOMEN%27S%20TAILORING%20%26%20FASHION%20SYSTEM%20DESCRIPTION/`. The project root redirects to `public/index.php`.
5. Sign in with the development seed account:

   - Username: `admin`
   - Password: `Tailor@12345`

   Change this password after setup. To do so, sign in, open **Team**, edit the admin account, and enter a new password. A blank password on edit leaves the existing password unchanged.

The application entry point is `public/index.php`. For deployment, configure Apache's document root to the `public` directory so configuration, PHP source, and SQL files are outside the web root. The root `.htaccess` also blocks direct access to source/configuration and SQL files when the project is served from an ordinary XAMPP subfolder.

## Database design (3NF)

There are four entities, each with a single-column primary key. Customer measurements (bust, waist, hip, shoulder, sleeve and garment length) use separate nullable decimal columns instead of a delimited text value; fitting notes are optional text:

| Entity | Primary key | Attributes / purpose |
|---|---|---|
| `users` | `user_id` | Unique username and email, password hash, role, creation timestamp |
| `tailors` | `tailor_id` | Tailor name, phone and specialty |
| `customers` | `customer_id` | Customer name, phone, individual nullable measurements in centimetres, and fitting notes |
| `orders` | `order_id` | Customer and tailor foreign keys, garment, amount, due date and status |

`orders.customer_id` references `customers.customer_id`; `orders.tailor_id` references `tailors.tailor_id`. Both foreign keys restrict deletion of referenced records. Each table describes one entity; each measurement column stores one value, and names/phones are not copied into orders. The user credentials are unique in their own table, while all order-specific facts depend on `order_id`. These properties avoid repeating customer/tailor data and transitive dependencies in the order table. Unique keys, not-null constraints, enum values, indexes and foreign keys enforce integrity at the database layer.

## Architecture and routes

- `public/index.php` — front controller and route dispatch
- `src/Controllers/` — authentication, entity CRUD and JSON search coordination
- `src/Models/RecordModel.php` — PDO queries and persistence
- `src/Support/` — connection, entity definitions and shared session/escaping/CSRF helpers
- `public/Views/` — layout and server-rendered pages
- `public/assets/` — responsive styles and progressive-enhancement JavaScript

All page routes use `public/index.php?route=...`:

| Route | Access | Purpose |
|---|---|---|
| `?route=login` | Signed out | Sign in |
| `?route=logout` | Signed in, POST | Sign out |
| `?route=dashboard` | Signed in | Counts and recent orders |
| `?route=orders` | Signed in | Order CRUD |
| `?route=customers` | Signed in | Customer CRUD |
| `?route=tailors` | Signed in | Tailor CRUD |
| `?route=users` | Administrator | Team-account CRUD |
| `?route=api-search&entity=orders&search=dress` | Signed in | JSON live search (also supports `users`, admin-only) |

For each entity, `&action=new` displays a create form, `&action=edit&id=N` displays an edit form, and POST requests to `&action=save` or `&action=delete` make changes. Invalid input is re-rendered with field-level errors and preserved values. Successful mutations use Post-Redirect-Get and a one-time session message.

## Security notes

- Every database value is passed through a PDO prepared statement. Dynamic table/column names come only from the fixed entity definitions.
- PHP validates required fields, email/number/date values, enum values, unique account fields and order relationships; the database independently enforces constraints.
- Views use `htmlspecialchars()` via `e()`. Live search renders data using DOM `textContent`, not interpolated HTML.
- Passwords are stored with `password_hash()` and checked with `password_verify()`. Password hashes are never rendered or returned by search.
- Forms that change data require POST and a per-session CSRF token. Sessions use strict mode, HttpOnly and SameSite=Lax cookies, and regenerate the ID at sign-in.
- Team account management is administrator-only. A user cannot delete their own active account. Referenced customers/tailors cannot be deleted while orders refer to them.
- Public errors do not display SQL or exception messages. Database exceptions are written to the PHP error log; verify the log location in your local PHP/Apache configuration.

### Smoke checks run during implementation

| Check | Observed result |
|---|---|
| `php -l` on all project PHP files | All files passed |
| Local HTTP GET for login and CSS | Login `200`; stylesheet `200` and loaded |
| Unauthenticated dashboard request | Redirected to the sign-in page |
| Unauthenticated JSON search | `401` with a JSON error response |
| Direct requests for source, views, config and SQL files | Blocked with `403` |
| Browser layout at mobile and desktop emulated widths | No horizontal overflow; responsive layout loaded |
| `password_verify()` against the seeded hash and documented password | Returned `true` |

Database-backed acceptance cases above still require importing the schema and setting `DB_PASS` to the local MySQL password. They were not claimed as executed in this workspace.
