# UniRide

A chacun sa destination, a tous une solution. Web platform helping students find transport home and share rides.
Team: Soulaima Mzoughi, Samar Ghiloufi.

Stack: HTML, CSS, JavaScript, PHP, PHP sessions. Storage: text files (one JSON object per line) in `data/`, no database.

## Run (XAMPP)

1. Start Apache in the XAMPP Control Panel.
2. Copy this folder to `C:\xampp\htdocs\uniride`.
3. Open http://localhost/uniride/

Default admin (change before any real use): `admin@uniride.local` / `admin123`
(created on first request if no users exist; edit `seed_data()` in `includes/storage.php` to change it).

## Layout

- `public/` pages: index, register, login, logout, search, results, rides, dashboard, admin
- `includes/` bootstrap (sessions, CSRF, helpers) and flat-file storage
- `data/` runtime `.txt` files (git-ignored)
