<?php
// Include the core database configuration (PDO)
require_once __DIR__ . '/database.php';

// Maintain mysqli connection for backward compatibility if any old code uses it
if (!isset($conn)) {
    try {
        $conn = new mysqli($host, $username, $password, $dbname);
        if ($conn->connect_error) {
            error_log("Mysqli connection failed: " . $conn->connect_error);
        }
    } catch (Exception $e) {
        error_log("Mysqli initialization failed: " . $e->getMessage());
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application settings
if (!defined('APP_NAME')) define('APP_NAME', 'BrgySync Management System');
if (!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
?>
