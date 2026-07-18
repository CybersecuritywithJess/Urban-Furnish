# Urban Furnish

A furniture store web app built with plain PHP, MySQL, HTML, CSS and a little vanilla JavaScript. No frameworks, no build step — the goal was to keep the whole stack simple enough to run straight out of an XAMPP install.

Customers can browse the catalogue, filter by room category, search, view product pages, manage a session-based cart and go through a demo checkout. There's also user registration and login backed by MySQL.

## Tech stack

| Layer     | What's used                                  |
|-----------|----------------------------------------------|
| Backend   | PHP 8 (PDO with prepared statements)         |
| Database  | MySQL / MariaDB                              |
| Frontend  | HTML, CSS (single stylesheet), vanilla JS    |
| Server    | Apache via XAMPP (or PHP's built-in server)  |

## Features

- Product catalogue loaded from MySQL, with category filters (Living Room, Bedroom, Dining Room, Office, Outdoor), keyword search and price sorting
- Product detail pages with an image gallery, colour/finish options and related products
- Shopping cart stored in the PHP session — add, update quantities, remove items
- Checkout flow with an order summary (payment is simulated, nothing is charged)
- User registration and login with `password_hash()` / `password_verify()`
- Responsive layout — collapsible mobile nav, grids that stack on smaller screens
- All user-facing output escaped with `htmlspecialchars`, all queries parameterised

## Getting started

You need a way to run PHP and MySQL locally. The steps below assume [XAMPP](https://www.apachefriends.org/), but any Apache + PHP + MySQL setup works.

1. **Get the code into your web root.** Clone (or copy) this folder into `C:\xampp\htdocs`:

   ```
   cd C:\xampp\htdocs
   git clone https://github.com/CybersecuritywithJess/Urban-Furnish.git Urban-furnish
   ```

2. **Start Apache and MySQL** from the XAMPP control panel.

3. **Create the database.** Open phpMyAdmin (`http://localhost/phpmyadmin`), go to *Import* and load `install.sql`. This creates the `urban_furnish` database with the `users` and `products` tables and seeds eight sample products.

   Or from the command line:

   ```
   C:\xampp\mysql\bin\mysql.exe -u root < install.sql
   ```

   Note: `install.sql` appends its sample rows each time it runs, so import it once. If you end up with duplicate products, drop the database and import again.

4. **Check the database credentials.** `db.php` defaults to host `127.0.0.1`, user `root`, empty password — the XAMPP defaults. Edit that file if your setup differs.

5. **Open the site** at `http://localhost/Urban-furnish/index.php`.

No Apache? PHP's built-in server also works for development:

```
php -S localhost:8000
```

then browse to `http://localhost:8000/index.php` (MySQL still has to be running).

## Project structure

```
Urban-furnish/
├── index.php          Homepage — hero, collections, featured products
├── shop.php           Catalogue with search, category filter and sorting
├── product.php        Product detail page with gallery and related items
├── cart.php           Session cart (add / update / remove)
├── checkout.php       Demo checkout and order summary
├── login.php          Login form
├── register.php       Account registration
├── logout.php         Ends the session
├── about.php          About / brand page
├── header.php         Shared <head>, navigation and session bootstrap
├── footer.php         Shared footer
├── db.php             PDO connection settings
├── functions.php      Shared helpers (queries, cart logic, sanitising)
├── install.sql        Schema plus sample data
└── assets/
    ├── css/style.css  All styling, including responsive breakpoints
    └── js/script.js   Mobile menu, gallery thumbnails, filter auto-submit
```

## Things to know

- Product photos are hotlinked from Unsplash, so the site needs an internet connection to display images.
- The cart lives in `$_SESSION`, not the database — it resets when the session ends and doesn't require login.
- Checkout is intentionally fake: it validates the form, clears the cart and shows a confirmation. No payment details are stored or sent anywhere.
- Auth is deliberately minimal (no email verification, password reset or rate limiting). Fine for a demo or coursework, not for production as-is.

## Ideas for later

- Persist orders to an `orders` table at checkout
- Admin screen for adding and editing products
- Pagination once the catalogue grows past one page
- Product reviews tied to user accounts
