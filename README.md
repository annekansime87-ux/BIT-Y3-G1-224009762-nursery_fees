# Online Nursery School Fees System
#video demo link to google drive
https://drive.google.com/file/d/1yXgZ4vThl-P2L3McNiYCKdfWJfN_yudM/view?usp=drive_link
Student: KANSIME ANNAH
Registration number: 224009762

## Requirements

- Windows/XAMPP
- PHP 8.2 or compatible
- MySQL or MariaDB
- A modern browser

## Database setup

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin or MySQL and run `database/schema.sql`.
3. Run `database/seed.sql`.

The schema creates only the assigned entities:

- `users`
- `parents`
- `pupils`
- `fees`

Relationships:

- `pupils.parent_id` references `parents.parent_id`
- `fees.pupil_id` references `pupils.pupil_id`

## Run

Start Apache and MySQL in the XAMPP Control Panel, then open the project at:

```text
http://localhost/Nursary/
```

Routes use `index.php` query parameters, so Apache rewrite rules and `.htaccess`
are not required.

Alternatively, run PHP's built-in server from the project root:

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public public/index.php
```

Open `http://localhost:8000`.

## Demo login

- Email: `admin@nsf.rw`
- Password: `password123`

## Routes

- `/` public home page
- `/about` about page
- `/login`, `/register`, `/logout`
- `/dashboard` authenticated fee overview
- `/pupils`, `/pupils/new`, `/pupils/edit?id=...`
- `/parents`, `/parents/new`, `/parents/edit?id=...`
- `/fees`, `/fees/new`, `/fees/edit?id=...`
- `/fees/receipt?id=...` displays a payment receipt on screen
- `/fees/receipt/download?id=...` downloads the receipt as a PDF
- `/fees/report` displays all fee records and payment totals
- `/fees/report/preview` opens an on-screen preview of the complete payment report
- `/fees/report/view` serves the report PDF inline for the preview
- `/fees/report/download` downloads the complete payment report as a PDF
- `/api/fees?q=&status=`

## Database environment variables

The defaults are `127.0.0.1`, port `3306`, database `nursery_fees`, user `root`, and an empty password. The following variables can override them:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`


## Implementation
The application uses vanilla PHP, HTML5, CSS3, JavaScript, MySQL, PDO prepared statements, MVC-style controllers/models/views, CSRF tokens, password hashing, output escaping, server-side validation, sessions, a Fetch-based fee search API, on-screen fee receipts, and downloadable receipt and payment-report PDFs.
