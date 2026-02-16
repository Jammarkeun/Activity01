<?php
// Load security and environment
require_once __DIR__ . '/../includes/security.php';

// Database configuration from environment
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_USERNAME', env('DB_USER', 'root'));
define('DB_PASSWORD', env('DB_PASS', ''));
define('DB_NAME', env('DB_NAME', 'skillsphere'));

// Base URL configuration
define('BASE_URL', env('BASE_URL', ''));
define('BASE_PATH', dirname(dirname(__FILE__)));

// Set timezone
date_default_timezone_set('Asia/Manila');

// Error reporting based on environment
if (env('APP_ENV') === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Log error instead of displaying it
    error_log("Database connection failed: " . $e->getMessage());
    die("Connection failed. Please try again later.");
}

// Database helper functions
function executeQuery($query, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt;
    } catch(PDOException $e) {
        error_log("Query execution failed: " . $e->getMessage());
        return false;
    }
}

function getLastInsertId() {
    global $pdo;
    return $pdo->lastInsertId();
}

function beginTransaction() {
    global $pdo;
    return $pdo->beginTransaction();
}

function commit() {
    global $pdo;
    return $pdo->commit();
}

function rollback() {
    global $pdo;
    return $pdo->rollback();
}
?>
