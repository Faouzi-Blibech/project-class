# UniRide: project guide

Written simply, for a beginner (and for Claude Code, which reads this file automatically).

## 1. What is this project?

UniRide is a small website for university students. A student can:
- look up ways to get home (bus, taxi, metro) with a price and a duration,
- post a ride ("I drive to Gare on Friday at 5pm, 3 seats"),
- ask to join another student's ride.

An admin keeps the site clean (removes users, removes ads, edits transport info).

Team: Soulaima Mzoughi and Samar Ghiloufi. The original proposal is the PDF in this folder.

## 2. The tools, in plain words

| Tool | What it does here |
|------|-------------------|
| HTML | The structure of each page (titles, forms, tables). It is written inside the PHP files. |
| CSS | The look: colors, spacing. One file: `public/assets/css/style.css`. |
| JavaScript | A tiny bit of behavior: asks "Confirm?" before any red Delete button. File: `public/assets/js/app.js`. |
| PHP | Runs on the server. Reads forms, checks logins, reads and writes the data, then builds the HTML page. |
| PHP sessions | How the site remembers you are logged in between pages. |
| .txt files | The "database". No real database is used, only text files. |
| XAMPP (Apache + PHP) | Runs the site on your own computer. |

## 3. How to run it (XAMPP)

1. Install and open XAMPP, then start **Apache** in the XAMPP Control Panel. (MySQL is not needed.)
2. Copy this whole project folder into `C:\xampp\htdocs\` and name it `uniride`.
3. Open http://localhost/uniride/ in your browser. It jumps to the site in `public/`.
4. Admin login: `admin@uniride.local` / `admin123`. To change it, edit `seed_data()` in `includes/storage.php` before the first visit (or delete `data/users.txt` and visit again).
5. Stop by clicking Stop next to Apache.

Edit any file and refresh the browser. No restart needed.

If you get a "cannot write" error, check that the `data/` folder is not read-only (right click, Properties).

Note: `data/` and `includes/` each contain a `.htaccess` file with `Require all denied`. It stops people opening `data/users.txt` or the code in the browser. Do not delete those files.

## 4. Folder map

```
public/        the pages people open in the browser
  index.php      home page
  register.php   create an account
  login.php      log in
  logout.php     log out
  search.php     form: from, to, date, time
  results.php    transport options + matching shared rides
  rides.php      list of shared rides, publish a ride, ask to join
  dashboard.php  my profile, my rides, requests I received and sent
  admin.php      admin only: users, rides, transport info
  assets/        css/ and js/
index.php      sends visitors to public/ (XAMPP convenience)
includes/      code shared by all pages (not reachable from the browser)
  bootstrap.php  starts the session, helpers, security checks, page header/footer
  storage.php    reads and writes the .txt files
data/          the .txt files, created automatically on first run (git-ignored)
```

## 5. How a page works (follow one request)

Example: someone submits the login form.

1. The browser sends the form to `login.php`.
2. `login.php` loads `includes/bootstrap.php` (starts the session, prepares helpers).
3. It looks the email up in `data/users.txt` and checks the password.
4. If correct, it saves the user id in the session (`$_SESSION['uid']`) and redirects to the dashboard.
5. If wrong, it shows an error and the form again.

Almost every page follows this shape: load bootstrap, handle a form if one was sent (POST), then print the HTML.

## 6. How data is stored

Each `.txt` file in `data/` holds one record per line, written as JSON:

```
{"id":1,"name":"Admin","email":"admin@uniride.local","password":"$2y$...","university":"","role":"admin"}
```

| File | Contains |
|------|----------|
| users.txt | accounts (`role` is `student` or `admin`) |
| rides.txt | published shared rides |
| requests.txt | "I want to join your ride" requests, with status `pending`, `accepted` or `refused` |
| transport.txt | the bus/taxi/metro options shown in search results (from, to, mode, price, duration) |

The functions in `includes/storage.php` you will use most:
- `read_all('rides')` returns all rides as an array.
- `insert('rides', [...])` adds a record and gives it the next `id`.
- `find_by('users', 'email', $email)` finds one record.
- `update_by_id('users', $id, ['name' => 'New'])` changes fields.
- `delete_by_id('rides', $id)` removes a record.

Files are locked while written, so two people clicking at the same time do not corrupt them.
To reset everything, stop the app and delete the `data/*.txt` files; they are recreated on next start.

## 7. Security basics already built in (keep them)

- Passwords are never stored as text. `password_hash` / `password_verify` are used.
- Every form includes a hidden CSRF token (`csrf_field()`) and every POST calls `csrf_check()`. This blocks fake forms from other sites. A new form needs both.
- Everything printed into a page goes through `e(...)`. This stops people injecting JavaScript through names or notes. Always use `e()` when printing user text.
- `require_login()` and `require_admin()` at the top of a page protect it. A new private page must call one of them.
- The session id is regenerated at login.

## 8. Recipe: add a new page

1. Create `public/mypage.php`.
2. Start with: `require __DIR__ . '/../includes/bootstrap.php';`
3. Add `$u = require_login();` if only logged-in users may see it.
4. Handle a form: `if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); ... redirect('mypage.php'); }`
5. Print with `page_header('Title');` then your HTML, then `page_footer();`
6. Add a link in the menu: edit `page_header()` in `includes/bootstrap.php`.

## 9. Ideas to improve it later

- Filter shared rides by date and by route on `rides.php`.
- Show how many seats are left, and reduce them when a request is accepted.
- Let admins edit a transport option (today they can only add or delete).
- Show the ride title instead of `#id` in the dashboard request lists.
- Move to a real database (SQLite or MySQL) if many users are expected: text files are fine for a class project but slow and fragile at scale.

## 10. Rules for working on this repo

- Keep it plain PHP, HTML, CSS and JavaScript. No frameworks or databases (the proposal says text files).
- Do not commit `data/*.txt` (they hold real accounts).
- Do not commit or push unless the owner asks.
- No emojis in code, docs or commit messages.
- Run it with XAMPP (section 3). No Docker.
- Keep the `.htaccess` files in `data/` and `includes/`.
