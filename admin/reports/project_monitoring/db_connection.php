<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Establish database connections using centralized config
try {
    // Connection to the first database (project monitoring)
    $conn1 = DatabaseConfig::getPDOConnection('project_monitoring');
    
    // Connection to the second database (expense details)
    $conn2 = DatabaseConfig::getPDOConnection('expense_details');

    // Query to retrieve data from `projectmonitoring_2024`
    $sql1 = "SELECT * FROM projectmonitoring_2024";
    $stmt1 = $conn1->prepare($sql1);
    $stmt1->execute();
    $projects = $stmt1->fetchAll(PDO::FETCH_ASSOC);
    
    // You can also query the second database for expense details, if needed
    // Example query for the second database (uncomment if required):
    // $sql2 = "SELECT * FROM expensedetails";
    // $stmt2 = $conn2->prepare($sql2);
    // $stmt2->execute();
    // $expenses = $stmt2->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Handle connection errors
    echo "Database connection failed: " . $e->getMessage();
    exit; // Exit if there is a connection error
}

// Optional: You can return the $projects data if needed
// return $projects;  // If you want to return the result to another script
?>
