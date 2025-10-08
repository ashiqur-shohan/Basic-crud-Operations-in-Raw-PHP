

# Assignment 1 — User Information CRUD (PHP + MySQL)

A small PHP project that demonstrates a simple user information form with create, list, edit and delete features. The project uses PDO for database access and Tailwind-style utility classes for styling.

This README explains how to set up the project locally (Windows + XAMPP), import the database, configure the connection, and run the app.

## Project structure

- `index.php` — Form to create a new user
- `listing.php` — List all users with Edit and Delete actions
- `edit.php` — Edit user form (pre-fills values)
- `delete.php` — Handles deletion (via POST form)
- `db.php` — PDO MySQL connection settings
- `db.sql` — SQL dump to create the `user` table (import this)
- `README.md` — This file

## Requirements

- Windows (development tested with XAMPP)
- PHP 7.4+ (or PHP 8.x) enabled in XAMPP
- MySQL / MariaDB (bundled with XAMPP)
- A browser (Chrome/Edge/Firefox)

## Quick setup (XAMPP)

1. Install and run XAMPP (or your preferred PHP/MySQL stack).
2. Start Apache and MySQL from the XAMPP control panel.
3. Copy the project folder to your web root. For XAMPP the default path is:

	c:\xampp\htdocs\Assignment 1

4. Import the database:

	- Open phpMyAdmin (http://localhost/phpmyadmin)
	- Create a new database named `assignment` (or another name of your choice)
	- Import the `db.sql` file bundled in the project (this will create the `user` table)

	Alternatively, you can run the SQL from `db.sql` using the mysql CLI.

5. Configure database credentials in `db.php` if needed. Current default values (in `db.php`):

	- host: `localhost`
	- port: `3306`
	- dbName: `(your db name)`
	- username: `(your username)`
	- password: `(your db password)`

	If you changed the database name, username, or password, update those values in `db.php`.

6. Open the app in your browser:

	http://localhost/Assignment%201/index.php

