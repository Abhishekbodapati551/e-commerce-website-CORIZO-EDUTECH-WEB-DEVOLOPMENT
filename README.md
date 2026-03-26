# Simple PHP + MySQL E-commerce Project

This is a minimal, educational e-commerce project (PHP + MySQL) including:
- User registration/login
- Product listing & product page
- Session-based cart, checkout (Cash on Delivery)
- User order history
- Admin area: login, add product, view products, view customers, view orders

---

## Quick setup (Windows with XAMPP) — step by step

1. Install XAMPP (or any PHP + MySQL stack) and start **Apache** and **MySQL**.
2. Open **phpMyAdmin** (http://localhost/phpmyadmin) and import the SQL:
   - Click "Import" and choose the file `sql/ecommerce.sql` from this project. This creates the database `ecommerce_db` and sample data.
   - Admin credentials: **username:** `admin` **password:** `admin123`
3. Place the project folder inside your webserver's document root:
   - For XAMPP: copy the folder `ecommerce_project` to `C:\xampp\htdocs\`
   - Or use VS Code with the PHP built-in server (you still need MySQL running).
4. Edit DB credentials if needed:
   - Open `includes/config.php` and set `$DB_USER`, `$DB_PASS` as appropriate.
5. Start the site:
   - In a browser go to `http://localhost/ecommerce_project/`
6. Admin:
   - Go to `http://localhost/ecommerce_project/admin/login.php` and login using the admin credentials above.
   - Use "Add Product" to upload product images (they are stored in `assets/uploads/`).
7. Run in VS Code:
   - Open this folder in VS Code.
   - Install PHP extension if desired.
   - Use the terminal to run PHP dev server (if not using Apache): `php -S localhost:8000`
   - Then visit `http://localhost:8000` but ensure MySQL is running.

---

## Notes & Security
- This is an educational starter project. For production you should:
  - Use prepared statements everywhere and validate/sanitize inputs.
  - Hash admin passwords using `password_hash()` (this demo stores admin seed using SHA2).
  - Protect file uploads (check MIME types, limit sizes, store outside webroot or use generated safe filenames).
  - Use CSRF tokens in forms and HTTPS.

---

## Files included
- `index.php`, `product.php`, `cart.php`, `checkout.php`, `register.php`, `login.php`, `orders.php`, `order_success.php`
- `includes/config.php`, `includes/header.php`, `includes/footer.php`
- `admin/` (admin pages)
- `css/style.css`
- `sql/ecommerce.sql` (DB schema + seed data)
- `assets/uploads/` (upload folder)

If you want, I can now:
- Add more features (search, categories, pagination, payment gateways),
- Improve security (password hashing for admin, CSRF tokens),
- Or create a downloadable ZIP of this project (I have already generated a ZIP for you).