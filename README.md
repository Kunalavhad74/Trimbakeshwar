Trimbakeshwar All-in-One (Basic)
=================================
This is a lightweight, self-contained PHP+SQLite app for:
 - Darshan token generation & queue
 - Pooja booking
 - Room booking
 - Transport booking
 - Simple admin panel

Requirements
------------
 - PHP 7.4+ with PDO_SQLITE enabled
 - To run locally: `php -S localhost:8000` from the project folder

Quick start
-----------
 1. Unzip the project.
 2. From the project folder run:
    php -S localhost:8000
 3. Open http://localhost:8000 in your browser.

Admin
-----
 - Visit /admin.php
 - Default password: admin123
 (Change it in config.php)

Notes
-----
 - Data is stored in `data.sqlite` file in project root.
 - This is a basic MVP to customize. No production hardening.
