# Aurora Luxe E‑commerce (PHP + MySQL)

Quick start (Windows + XAMPP or WAMP):

1. Place the `prjctit` folder in your web root (e.g., `C:/xampp/htdocs/aurora`).
2. Create a MySQL database named `ecommerce` and import `database/schema.sql`.
3. Update DB credentials in `config/config.php` if needed.
4. Start Apache + MySQL, then open `http://localhost/prjctit/public/index.php`.

Admin access:
- Manually set a user as admin: `UPDATE users SET role='admin' WHERE email='you@example.com';`

Notes:
- This starter includes routing, CSRF protection, Argon2id passwords, admin CRUD, cart UI, and checkout stub (Visa/Wish/OMT).
- Replace placeholder images and extend product/category rendering with real DB queries as desired.


