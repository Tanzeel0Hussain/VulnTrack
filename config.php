<?php
session_start();

// DATABASE CONFIGURATION (XAMPP / LOCALHOST BY DEFAULT)
$host = 'localhost'; 
$dbname = 'vulntrack';
$username = 'root';
$password = ''; // Default XAMPP password is empty

/* 
// TO DEPLOY ON HOSTING (like InfinityFree), replace the above with your hosting credentials:
$host = 'your_mysql_hostname'; 
$dbname = 'your_database_name'; 
$username = 'your_mysql_username';
$password = 'your_mysql_password';
*/

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch objects by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database Connection failed: " . $e->getMessage() . "<br>Please ensure you have created the database '" . $dbname . "', imported database.sql, and copied the correct MySQL Hostname from InfinityFree panel.");
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// CSRF Protection Helper
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
