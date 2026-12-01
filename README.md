# KigaliCars: Online Car Marketplace System

Student: KAYIRANGA IRAKOZE HONORE · Reg. No:224006671 · Group 1 · BIT Year 3
Repo name: BIT-Y3-G1-224006671-CarMarketplace

Sellers list cars, buyers browse and send enquiries, and admins moderate reported listings.
Built with vanilla PHP 8.1+ (MVC), MySQL (PDO + prepared statements), HTML5/CSS3 and vanilla JavaScript. No frameworks.

## Features

| Area | What it does |
|---|---|
| Accounts | Register (buyer or seller), log in/out, edit profile, delete account. Passwords use `password_hash()` / `password_verify()`. |
| Cars (full CRUD) | Sellers create, edit, mark sold/hidden and delete listings, with an optional validated photo. Public can browse and view. |
| Enquiries (full CRUD) | Anyone can send an enquiry (no login). Sellers read, edit, mark handled/new and delete them in their inbox. |
| Reports (full CRUD) | Logged-in users report a listing and can edit or withdraw their open reports. Admin reviews, dismisses, hides the car or deletes. |
| Users (full CRUD) | Admin lists, edits roles and deletes users. |
| Live search (Fetch/JSON API) | `GET index.php?page=api&action=search&q=&make=&min_price=&max_price=&year_from=&p=` returns JSON; the browse page updates as you type. Works without JavaScript too. |

The seed data includes 28 sample listings, with bundled illustrative car photos. Some photos are reused across listings and are examples only; replace them with accurate vehicle photos before using the marketplace for real listings.

Header photo attribution: “2020 BMW 4” by 多多123, via [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:2020_BMW_4.jpg), licensed under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). The photo is displayed cropped in the header.

## Architecture (MVC)

```
public/            web root (front controller index.php, assets/, uploads/)
app/Database.php   PDO singleton (prepared statements only, exceptions on error)
app/helpers.php    sessions, CSRF, escaping, flash, auth guards, upload validation
app/models/        User, Car, Enquiry, Report  (all SQL lives here)
app/controllers/   Auth, Car, Enquiry, Report, Admin, Api
app/views/         PHP templates + layout
database/          schema.sql, seed.sql
docs/              ERD.md, TEST_PLAN.md
```

Routing: `index.php?page=<controller>&action=<method>`, e.g. `?page=cars&action=show&id=1`.

## Setup

**Requirements:** PHP 8.1+ with `pdo_mysql` and `fileinfo`, MySQL 8 or MariaDB 10.4+.

1. Clone the repo and open a terminal in the project folder.
2. Create the database and demo data:
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
   (phpMyAdmin/XAMPP: import `schema.sql`, then `seed.sql`.)
3. Edit `app/config.php` if your MySQL user/password differ (default `root` / empty password, database `car_marketplace`).
4. Start the server:
   ```bash
   php -S localhost:8000 -t public
   ```
   Open <http://localhost:8000>.
   *XAMPP alternative:* copy the folder into `htdocs` and open `http://localhost/<folder>/public/`.
5. Make sure `public/uploads/` is writable.

## Demo accounts

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Seller | `kigali_motors` | `Seller@123` |
| Seller | `honore` | `Seller@123` |
| Buyer | `aline` | `Buyer@123` |

## Routes

| Route | Who | Purpose |
|---|---|---|
| `?page=cars` | everyone | browse + live search |
| `?page=cars&action=show&id=N` | everyone | car detail + enquiry form |
| `?page=cars&action=create / store / edit / update / delete / status / mine` | seller (own cars), admin | listing CRUD |
| `?page=enquiries&action=store` | everyone (POST) | send enquiry |
| `?page=enquiries&action=inbox / edit / update / mark / delete` | seller (own cars), admin | enquiry CRUD |
| `?page=reports&action=create / store / mine / edit / update / delete` | logged-in users | report CRUD |
| `?page=reports&action=review / resolve` | admin | moderate reports |
| `?page=admin&action=index / users / user_edit / user_update / user_delete / cars` | admin | administration |
| `?page=auth&action=register / login / logout / profile / delete_account` | see page | accounts |
| `?page=api&action=search` | everyone | JSON search API |

## Security measures

- **SQL injection:** PDO with `ATTR_EMULATE_PREPARES = false`; every query is parameterised. Only integer-cast `LIMIT/OFFSET` are inlined.
- **XSS:** all output passes through `e()` (`htmlspecialchars` with `ENT_QUOTES`); the JS renders API data with `textContent`; Content-Security-Policy header blocks inline scripts.
- **CSRF:** a random per-session token is in every POST form and checked with `hash_equals()`. State changes are POST-only.
- **Passwords and sessions:** `password_hash()` / `password_verify()`, `session_regenerate_id()` on login, HttpOnly + SameSite cookies, login lock for 60 s after 5 failures.
- **Authorisation:** role checks on every action; sellers can only touch their own cars/enquiries (checked server-side, not just hidden in the UI).
- **Validation:** all fields validated on the server (and on the client for convenience).
- **Uploads:** size limit (2 MB), real MIME check with `finfo`, random filenames, scripts disabled in `uploads/`.

## Test evidence

See [`docs/TEST_PLAN.md`](docs/TEST_PLAN.md) (14 test cases: happy and failure paths). Fill the **Actual result / Pass** columns while you run them and attach screenshots in `docs/screenshots/`.

## Demo video checklist (2–3 min)

1. Browse + live search, open a car. 2. Send an enquiry (show a validation error first). 3. Log in as seller: add, edit, mark sold. 4. Inbox: mark handled. 5. Log in as buyer: report a listing. 6. Log in as admin: review the report, hide the car, manage users.
