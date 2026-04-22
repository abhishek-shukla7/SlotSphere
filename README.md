# Smart Vehicle Parking Assistance System

Full-stack dynamic parking management web app for localhost (XAMPP).

## Tech Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP 8+
- Database: MySQL

## Folder Structure

- `index.php` - landing page
- `login.php` / `register.php` - user authentication
- `dashboard.php` - user dashboard
- `book.php` - slot booking endpoint
- `admin.php` - admin login + control panel
- `api/slots.php` - live user dashboard data
- `api/update-slot.php` - optional IoT/API slot updater
- `config.php` - DB + app constants
- `functions.php` - auth + shared helpers
- `style.css` - modern responsive UI
- `script.js` - live updates + booking actions
- `database.sql` - DB schema + seed slots

## Setup (XAMPP)

1. Start Apache and MySQL in XAMPP Control Panel.
2. Create/import DB:
   - Open phpMyAdmin.
   - Import `database.sql`.
3. Place this project in: `C:\xampp\htdocs\vehicle_p`.
4. Visit: `http://localhost/vehicle_p`.

## Default Admin Login

- Email: `admin@parking.local`
- Password: `admin123`

Change admin credentials and API token in `config.php`.
id abhisame077@gmail.com--123456
id vasu077@gmail.com-vasu123
id rohit@gmail.com--123456

## Optional IoT API

Example request:

`http://localhost/vehicle_p/api/update-slot.php?token=change-this-token&id=1&status=occupied&vehicle=MH12AB1234`

