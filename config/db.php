<?php
/**
 * config/db.php
 * ---------------------------------------------------------------------------
 * Simple MySQL database connection using PHP's built-in MySQLi extension.
 * Default XAMPP credentials: host = "localhost", user = "root", pass = ""
 * ---------------------------------------------------------------------------
 */

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'supper_club_db';

// Keep errors friendly instead of crashing the page if MySQL is not started yet
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$db_error = null;

if ($conn->connect_error) {
    $db_error = 'Database connection error: ' . $conn->connect_error;
} else {
    $conn->set_charset('utf8mb4');
}

/**
 * Helper function to safely escape text before printing it in HTML (XSS protection).
 */
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
