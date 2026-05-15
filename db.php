<?php
/**
 * db.php — Database connection
 *
 * This file creates a PDO connection to MySQL and makes it available
 * as $pdo to any file that does: require "db.php";
 */

$host     = "localhost";
$dbname   = "student_management";
$username = "root";
$password = "";   // XAMPP default — no password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Throw exceptions on SQL errors (easier debugging)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Return rows as associative arrays by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
