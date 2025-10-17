# Lecture 4 User Registration Demo

A simple PHP/MySQL exercise showing how to collect registration details from a form, store them in a database, and display a success message. The workload is split across three small files for clarity.

## Project structure

```
Lecture4/
├── dbConnection.php      # Creates/returns a reusable MySQL connection and ensures schema exists
├── form_processor.php    # Handles POST submissions and saves registrations
├── user_registration.php # Presents the registration form
└── Lecture4.code-workspace
```

## Prerequisites

- **XAMPP** (or another Apache + MySQL stack). The code assumes the default XAMPP paths on Windows.
- PHP 8+ (bundled with XAMPP) and MySQL 8+.
- A MySQL user with access to create databases (default XAMPP `root` user with no password, update credentials in `dbConnection.php` if yours differ).

## Getting started

1. Copy the project folder into your web root (e.g. `C:\xampp\htdocs\Lecture4`).
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Visit the form in your browser:

   ```text
   http://localhost/Lecture4/user_registration.php
   ```

4. Submit the form. The handler will automatically:
   - Create the `lecture4_registration` database (if missing).
   - Ensure the `registrations` table exists.
   - Insert the submitted data.

5. Confirm the data via phpMyAdmin (`http://localhost/phpmyadmin`) or the MySQL command line:

   ```sql
   SELECT * FROM lecture4_registration.registrations;
   ```

## Customising

- **Database credentials:** Edit `dbConnection.php` (`$serverName`, `$userName`, `$password`).
- **Table structure:** Adjust the `CREATE TABLE` statement inside `dbConnection.php`.
- **Success page look & feel:** Update the HTML/CSS in `form_processor.php`.

## Troubleshooting

- **Blank page or errors?** Check the Apache error log (`C:\xampp\apache\logs\error.log`). The processor returns helpful HTML messages when something goes wrong.
- **Database connection failures:** Ensure MySQL is running and the credentials in `dbConnection.php` match your setup.
- **No data inserted:** Make sure all required fields are filled. The handler will refuse empty values.

---

Happy coding! Tweak the schema or UI to explore more advanced validation, password storage, or login flows.
