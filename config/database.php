<?php
// Creates the database connection used by the pages and tests.

function getConnection(): PDO
{
    // XAMPP's default local settings, not for a live website
    $host = 'localhost';
    $database = 'student_registration';
    $username = 'root';
    $password = '';

    $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // report errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // rows by column name
    ]);
}