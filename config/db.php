<?php
/**
 * config/db.php
 * Simple MySQL database connection using procedural MySQLi (XAMPP defaults).
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'supper_club_db';

$conn = null;
$db_error = '';

try {
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (Exception $e) {
    $db_error = 'Database connection error: ' . $e->getMessage();
}
