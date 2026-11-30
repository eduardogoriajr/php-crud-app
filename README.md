# PHP CRUD App

A small PHP + SQLite web app built while learning PHP. It started as a pile of class exercises and
has been tidied into one working system: user accounts, a student records manager (CRUD + a tiny
"store"), an employee list, a payroll calculator, and an image gallery with uploads.

## Features

| Area | What it does |
|------|--------------|
| **Accounts** | Register, log in and out. Passwords are hashed; accounts can be *active* or *inactive* and are typed customer / student / employee. |
| **Students** | Add, search, update and delete student profiles. |
| **Purchases** | Record a purchase for a student (CSS = 50, Programming = 60) and see their purchase history. |
| **Employees** | Add employees (rate, status, department) and list them. |
| **Payroll** | Calculator: rate x hours = gross, tax by department and bracket, net income. Nothing is stored. |
| **Gallery** | Upload images (JPG/PNG/GIF/WEBP, max 2 MB) and view them in a grid. |

## Requirements

- PHP 8.1 or newer with the `pdo_sqlite` and `fileinfo` extensions (both are included and enabled in XAMPP)
- Nothing else: no MySQL, no phpMyAdmin, no config to edit

## Run it

```bash
php -S localhost:8000 -t public
```

Or just double-click `run.bat` (Windows) / run `./run.sh` (Mac/Linux).

Open <http://localhost:8000>, click **New account**, register, and log in.
The SQLite database (`database/app.sqlite`) is created automatically on first run.

On Windows with XAMPP and no PHP on your PATH:

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public
```

Optional: copy `config/config.example.php` to `config/config.php` to change the timezone,
upload size limit or database location.

## Project layout

```
public/       web root: every page, style.css, uploads/
includes/     shared code: database, helpers (escaping, CSRF, layout), auth, payroll rules
config/       config.example.php (optional overrides)
database/     schema.sql (the SQLite file is created here on first run)
examples/     php-basics.php, the original learning script
```

## Payroll rules

| Gross income | IT / Management | Security / Service |
|--------------|-----------------|--------------------|
| above 20,000 | 20% | 15% |
| above 10,000 | 10% | 5% |
| otherwise    | 0%  | 0% |

Withholding tax = gross x rate; net = gross - withholding tax.

## Security notes

All database access uses prepared statements, output is HTML-escaped, forms carry CSRF tokens,
deletes are POST-only, passwords use `password_hash()`, and uploads are checked by real MIME type,
renamed, and stored in a folder where PHP execution is disabled (Apache `.htaccess`).
This is a learning project: if you deploy it publicly, serve it over HTTPS and add rate limiting
to the login.

## License

Public domain ([Unlicense](LICENSE)). Use it however you like.
