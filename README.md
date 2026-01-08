# CineArt

CineArt is a PHP + MySQL web application that simulates a real movie theater booking site. Users can browse the cinema catalog, view schedules, and manage their own profile, while admins can maintain movie content and showtimes.

## What it does
- Public-style experience for logged-in users to explore movies and cinema content
- User accounts with login and profile editing
- Admin interface to manage movies, slides, and schedules
- Simple role-based access (user vs admin)

## Screenshots
![Login screen](docs/screenshots/login.png)
![Main page](docs/screenshots/main.png)

## Requirements
- XAMPP (Apache + MySQL + PHP)
- MySQL database named `cineart`

## Setup
1. Copy this project into your XAMPP web root (example: `C:\xampp\htdocs\Cineart`).
2. Start Apache and MySQL in XAMPP.
3. Create the database and import the SQL:
   - Create a database named `cineart`.
   - Import `cineart (1).sql` into that database (phpMyAdmin or MySQL CLI).

## Run
Open `http://localhost/Cineart/Loginscreen.php` in your browser.

If you use different MySQL credentials, update the connection settings in the PHP files (they currently use `root` with an empty password).

## Test Accounts
User:
- Username: Luka
- Password: korisnik123

Admin:
- Username: Karlo
- Password: admin123
