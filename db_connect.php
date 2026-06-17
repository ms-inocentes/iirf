<?php
// db_connect.php
// Central database connection file. Include this wherever you need DB access.

$DB_HOST = "localhost";
$DB_USER = "root";        // change if you created a dedicated MySQL user
$DB_PASS = "";             // XAMPP's default root password is blank
$DB_NAME = "iirf";
$DB_PORT = 3306;           // change to 3307 (or whatever you set) if you moved the MySQL port

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
