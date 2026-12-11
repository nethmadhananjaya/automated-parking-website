# Automated Parking System

A web-based parking management application developed for City Center Parking using PHP and MySQL. Users can browse available parking packages, reserve parking slots, select payment methods, and view their payment history.

## Features

- User registration and login with securely hashed passwords.
- Parking slot booking with seven available parking packages.
- Parking rate of Rs. 200 per slot per hour.
- Payment method selection (Cash or Card at the Counter).
- Payment history management.
- Contact and feedback forms.
- CSRF token protection.
- Secure database operations using prepared statements.
- Output escaping to help prevent cross-site scripting (XSS).

## Technology Stack

- **Backend:** PHP 8.0+
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript
- **Libraries:** Swiper.js and Font Awesome (loaded via CDNs).
- **Local Development Environment:** WAMP Server / XAMPP

## Installation and Setup

### Run Locally Using WAMP Server

1. Clone this repository into the WAMP `www` directory (usually `C:\wamp64\www`).

2. Start WAMP Server and make sure both Apache and MySQL services are running. The WAMP Server icon should turn green.

3. Open phpMyAdmin in your browser:

   `http://localhost/phpmyadmin/`

4. Import the `database.sql` file into phpMyAdmin.

   **Warning:** The SQL script drops any existing `parking_db` database before creating a new one. Back up any existing database before importing.

5. Open `config.php` and check the database connection settings.

   Default local configuration:
   - Host: `localhost`
   - Username: `root`
   - Password: Empty (no password)
   - Database: `parking_db`

6. Open the application in your browser:

   `http://localhost/automated-parking-system/`

### Run Locally Using XAMPP

1. Clone this repository into the XAMPP `htdocs` directory (usually `C:\xampp\htdocs`).

2. Open the XAMPP Control Panel and start Apache and MySQL.

3. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

4. Import the `database.sql` file into phpMyAdmin.

   **Warning:** The SQL script drops any existing `parking_db` database before creating a new one. Back up any existing database before importing.

5. Check the database credentials in `config.php`.

   Default local configuration:
   - Host: `localhost`
   - Username: `root`
   - Password: Empty (no password)
   - Database: `parking_db`

6. Open the application in your browser:

   `http://localhost/automated-parking-system/`

## Project Structure

```text
automated-parking-system/
│
├── config.php
├── database.sql
├── index.php
├── assets/
├── css/
├── js/
└── README.md
```

*Note: The actual project structure may vary depending on the repository files.*

## Database

The application uses a MySQL database named `parking_db`. The database structure and initial setup are provided in `database.sql`.

## Security Notes

- Passwords are stored using secure password hashing.
- Prepared statements are used to help prevent SQL injection.
- CSRF tokens help protect against cross-site request forgery.
- User-provided output is escaped to reduce XSS risks.
- Default database credentials are intended for local development only.

## Author

Developed as a PHP and MySQL web application project.

## Watch Automated Parking Website Screen Recording.mp4
