<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'elektronik');
define('DB_PASS', 'elektronik');
define('DB_NAME', 'elektronik');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Optional: Error reporting untuk development
// Hilangkan di production
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>