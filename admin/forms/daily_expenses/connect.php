<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Create connection using centralized config
try {
    $conn = DatabaseConfig::getMySQLiConnection('daily_expenses');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}
?>