<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$database = "filborn_project_monitoring";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve and sanitize form data
if (isset($_POST['report-id']) && isset($_POST['report-description']) && isset($_POST['project-client']) &&
    isset($_POST['date-start']) && isset($_POST['date-finish']) && isset($_POST['accomplishment']) &&
    isset($_POST['remarks']) && isset($_POST['contracted-amount']) && isset($_POST['amount-collected'])) {

    // Sanitizing user input to prevent SQL injection
    $reportID = mysqli_real_escape_string($conn, $_POST['report-id']);
    $reportDescription = mysqli_real_escape_string($conn, $_POST['report-description']);
    $projectClient = mysqli_real_escape_string($conn, $_POST['project-client']);
    $dateStart = mysqli_real_escape_string($conn, $_POST['date-start']);
    $dateFinish = mysqli_real_escape_string($conn, $_POST['date-finish']);
    $accomplishment = mysqli_real_escape_string($conn, $_POST['accomplishment']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
    $contractedAmount = mysqli_real_escape_string($conn, $_POST['contracted-amount']);
    $amountCollected = mysqli_real_escape_string($conn, $_POST['amount-collected']);
    $balanceToCollect = $contractedAmount - $amountCollected;

    // Step 1: Generate a unique ExpensesID in the format 'EXP-XXXXXX'
    $expensesID = "EXP-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));

    // Step 2: Check if the ReportID already exists in the 'projectmonitoring_2024' table
    $checkReportQuery = "SELECT * FROM projectmonitoring_2024 WHERE ReportID = '$reportID'";
    $result = $conn->query($checkReportQuery);

    if ($result->num_rows > 0) {
        // Step 4.1.1: If the ReportID exists, do not add the record and tell the user the report already exists
        echo "Report with ID '$reportID' already exists.";
    } else {
        // Step 4.1.2: If the ReportID does not exist, insert the record into the 'projectmonitoring_2024' table
        // Insert the ExpensesID into the 'expense_details' table in 'filborn_expensedetails' database first
        $insertExpensesQuery = "INSERT INTO filborn_expensedetails.expense_details (ExpensesID) VALUES ('$expensesID')";
        if ($conn->query($insertExpensesQuery) === TRUE) {
            // Insert the new record into the 'projectmonitoring_2024' table
            $insertReportQuery = "INSERT INTO projectmonitoring_2024 (ReportID, ReportDescription, ProjectID, DateStart, DateFinish, Accomplishment, Remarks, ContractedAmount, AmountCollected, BalanceToBeCollected, ExpensesID)
                                  VALUES ('$reportID', '$reportDescription', '$projectClient', '$dateStart', '$dateFinish', '$accomplishment', '$remarks', '$contractedAmount', '$amountCollected', '$balanceToCollect', '$expensesID')";

            if ($conn->query($insertReportQuery) === TRUE) {
                echo "New report created successfully with ReportID: $reportID and ExpensesID: $expensesID";
            } else {
                echo "Error inserting report: " . $conn->error;
            }
        } else {
            echo "Error inserting ExpensesID into expense_details table: " . $conn->error;
        }
    }
} else {
    echo "All fields are required.";
}

// Close the connection
$conn->close();
?>