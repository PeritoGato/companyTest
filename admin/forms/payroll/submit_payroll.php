<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Create connection
try {
    $conn = DatabaseConfig::getMySQLiConnection('payroll');
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get form input
$projectName = $_POST['project-name'];
$payrollMonth = $_POST['payroll-month'];
$payrollDay = $_POST['payroll-day'];
$payrollAmount = $_POST['payroll-amount'];

// Combine payroll-month and payroll-day into 'MonthDay' format
$payrollDate = $payrollMonth . $payrollDay;

// Check if the project exists
$sqlCheck = "SELECT * FROM payroll_2024 WHERE ProjectID = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("s", $projectName);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows > 0) {
    // Project exists: update the record
    $updateSql = "UPDATE payroll_2024 SET `$payrollDate` = ? WHERE ProjectID = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ds", $payrollAmount, $projectName);
    
    if ($updateStmt->execute()) {
        echo "Payroll record updated successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $updateStmt->close();
} else {
    // Project does not exist: insert a new record
    $insertSql = "INSERT INTO payroll_2024 (ProjectID, `$payrollDate`) VALUES (?, ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("sd", $projectName, $payrollAmount);
    
    if ($insertStmt->execute()) {
        echo "New payroll record added successfully.";
    } else {
        echo "Error adding record: " . $conn->error;
    }
    $insertStmt->close();
}

// Dynamically calculate the TotalPayroll column
$sumSql = "
    UPDATE payroll_2024 
    SET TotalPayroll = (
        COALESCE(`January15`, 0) +
        COALESCE(`January30`, 0) +
        COALESCE(`February15`, 0) +
        COALESCE(`February30`, 0) +
        COALESCE(`March15`, 0) +
        COALESCE(`March30`, 0) +
        COALESCE(`April15`, 0) +
        COALESCE(`April30`, 0) +
        COALESCE(`May15`, 0) +
        COALESCE(`May30`, 0) +
        COALESCE(`June15`, 0) +
        COALESCE(`June30`, 0) +
        COALESCE(`July15`, 0) +
        COALESCE(`July30`, 0) +
        COALESCE(`August15`, 0) +
        COALESCE(`August30`, 0) +
        COALESCE(`September15`, 0) +
        COALESCE(`September30`, 0) +
        COALESCE(`October15`, 0) +
        COALESCE(`October30`, 0) +
        COALESCE(`November15`, 0) +
        COALESCE(`November30`, 0) +
        COALESCE(`December15`, 0) +
        COALESCE(`December30`, 0)
    )
    WHERE ProjectID = ?";
$sumStmt = $conn->prepare($sumSql);
$sumStmt->bind_param("s", $projectName);

if ($sumStmt->execute()) {
    echo "TotalPayroll column updated successfully.";
} else {
    echo "Error updating TotalPayroll: " . $conn->error;
}
$sumStmt->close();

// Close connections
$stmtCheck->close();
$conn->close();
?>