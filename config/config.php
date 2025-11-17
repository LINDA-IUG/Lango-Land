<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Set base path
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// Include database configuration
require_once BASE_PATH . '/config/database.php';

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function isLoggedIn() {
    return isset($_SESSION['parent_id']) || isset($_COOKIE['parent_id']);
}

function getParentId() {
    if (isset($_SESSION['parent_id'])) {
        return $_SESSION['parent_id'];
    } elseif (isset($_COOKIE['parent_id'])) {
        return $_COOKIE['parent_id'];
    }
    return null;
}

// Auto-load helper functions
require_once BASE_PATH . '/config/helpers.php';
?>