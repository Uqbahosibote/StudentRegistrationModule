# Student Registration Module

A simple PHP and MySQL module for managing student records.

## Features
- Register a student
- View the student list and each student's details
- Update a student's details

## Business rules
- Admission number, first name, last name, date of birth, gender and course are mandatory.
- Date of birth must be a real date in the past.
- Gender must be Male or Female.
- Admission numbers must be unique.
- An admission number cannot be changed after registration.

## Requirements
- XAMPP with PHP 8.2 or higher
- PHPUnit 11 (for tests)

## Setup
1. Place the project in `C:\xampp\htdocs\studentregistrationmodule`.
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin and run the SQL in `database/schema.sql`.
4. Visit http://localhost/studentregistrationmodule/

The database connection in `config/database.php` uses XAMPP's default user (`root`, no password).

## Running the tests
1. Download https://phar.phpunit.de/phpunit-11.phar into the project folder and rename it to `phpunit.phar`.
2. With MySQL running, run this in Git Bash from the project folder:

```
/c/xampp/php/php.exe phpunit.phar tests
```

The tests undo their own database changes.