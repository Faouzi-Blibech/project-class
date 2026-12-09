# UniRide

A chacun sa destination, a tous une solution. Web platform helping students find transport home and share rides.
Team: Soulaima Mzoughi, Samar Ghiloufi.

Stack: HTML, CSS, JavaScript, PHP, PHP sessions. Storage: text files (one JSON object per line) in `data/`, no database.

## Run

    docker compose up --build

Open http://localhost:8080. Default admin (change before any real use): `admin@uniride.local` / `admin123`
(set `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `docker-compose.yml`; the admin is created on first request if no users exist).

## Layout

- `public/` pages: index, register, login, logout, search, results, rides, dashboard, admin
- `includes/` bootstrap (sessions, CSRF, helpers) and flat-file storage
- `data/` runtime `.txt` files (git-ignored)
