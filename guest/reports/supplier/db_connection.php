<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Create a connection using centralized config
try {
    $conn = DatabaseConfig::getMySQLiConnection('supplier');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

// Uncomment the following line to confirm connection for debugging purposes
// echo "Connected successfully";
?>
