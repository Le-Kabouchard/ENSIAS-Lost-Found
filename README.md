# ENSIAS Lost & Found

A simple Lost & Found web application built with HTML5, CSS3, PHP (MVC-style), and MySQL.

## Features
- User registration, login, and logout
- Role-based access with student, professor, and admin support
- Report lost items
- Report found items
- Search lost and found listings
- Claim workflow for found items with admin review
- Password reset link generation
- User profile page with claim history and account management
- QR code generation for profile pages and claim links
- CSRF protection for all forms
- Match lost reports with found reports using a scoring algorithm
- Image upload support
- Flash messages and responsive ENSIAS-style UI

## Setup
1. Place the `Project` folder in `htdocs`.
2. Import `database.sql` into MySQL.
3. Adjust database credentials in `config/database.php` if needed.
4. Open `http://localhost/Project/public/` in your browser.

## Admin access
- To access the admin dashboard, set a user's `role` to `admin` in the `users` table.

## File structure
- `config/` — database connection, helpers, and bootstrap loader
- `models/` — data models for users, lost items, found items, and matching
- `controllers/` — authentication and item controllers
- `views/` — HTML view templates
- `public/` — web-accessible pages, CSS, and uploads

## Matching algorithm
Matches lost and found items using:
- Title similarity: 40%
- Description similarity: 30%
- Category match: 20%
- Date proximity: 10%

Only matches scoring above 50% are shown.
