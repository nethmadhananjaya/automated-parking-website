# Automated Parking System

A web application for City Center Parking, built with PHP and MySQL. Users can browse parking packages, reserve slots and record how they will pay.

## Features

- User registration and login with hashed passwords
- Slot booking with seven parking system packages (Rs. 200 per slot per hour)
- Payment method selection (cash or card at counter) and payment history
- Contact and feedback forms
- CSRF tokens, prepared statements and escaped output

## Tech stack

PHP 8.0+, MySQL/MariaDB, HTML, CSS, JavaScript, Swiper and Font Awesome (loaded from CDNs).

## Run locally (XAMPP)

1. Clone this repository into `htdocs`.
2. Start Apache and MySQL.
3. Import `database.sql` in phpMyAdmin.
   **Warning:** the script drops any existing `parking_db` database first.
4. Check the database credentials in `config.php` (default: `root` with no password, for local use only).
5. Open the application in your browser: `http://localhost/automated-parking-system/`.



## Run Locally (WAMP Server)

1. Clone this repository into the WAMP `www` directory (usually `C:\wamp64\www`).
2. Start WAMP Server and make sure the Apache and MySQL services are running (WAMP icon should be green).
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
4. Import `database.sql` into phpMyAdmin.
   **Warning:** The SQL script drops any existing `parking_db` database before creating a new one. Back up existing data before importing.
5. Check the database credentials in `config.php` (default: `root` with no password for a standard local WAMP installation).
6. Open the application in your browser: `http://localhost/automated-parking-system/`