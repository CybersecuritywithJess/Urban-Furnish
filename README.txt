Urban Furnish - PHP / MySQL Furniture Store

Setup instructions:
1. Copy this folder into your XAMPP htdocs directory, or configure a virtual host pointing to this folder.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import install.sql, or run the SQL file directly to create the urban_furnish database.
4. In db.php, update the values for $DB_HOST, $DB_USER, and $DB_PASS if your MySQL credentials are different.
5. Access the site at http://localhost/Urban-furnish/index.php (or your configured URL).

Files:
- index.php: homepage
- shop.php: product browsing and filters
- login.php / register.php: user authentication
- cart.php: cart management
- checkout.php: simple checkout flow
- db.php: database connection
- functions.php: shared helpers
- install.sql: database schema and sample data
- assets/css/style.css: site styling
- assets/js/script.js: client-side enhancements

Notes:
- Cart state is stored in PHP session.
- Products are loaded from MySQL.
- Authentication is basic and for demo purposes.
