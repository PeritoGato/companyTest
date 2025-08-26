<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$database = "filborn_project_expenses";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$projectName = $_POST['project-name'];

// Step 1: Clean the project name by replacing spaces with underscores
$projectNameSanitized = str_replace(' ', '_', $projectName);

// Step 2: Sanitize the project name to avoid SQL injection issues
$projectNameSanitized = mysqli_real_escape_string($conn, $projectNameSanitized);

// Step 3: Check if the table with the same name as the project already exists
$checkTableQuery = "SHOW TABLES LIKE '$projectNameSanitized'";
$result = $conn->query($checkTableQuery);

// Step 4: If the table does not exist, create it
if ($result->num_rows == 0) {
    // Create a new table with fields ProjectID, ProjectDate, ItemDescription, SupplierID, Amount, VAT, ExpensesID
    $createTableQuery = "CREATE TABLE `$projectNameSanitized` (
        ProjectID VARCHAR(255),
        ProjectDate DATE,
        ItemDescription VARCHAR(255),
        SupplierID VARCHAR(255),
        Amount DECIMAL(11, 2),
        VAT DECIMAL(11, 2),
        ExpensesID VARCHAR(255),
        PRIMARY KEY (ProjectID),
        FOREIGN KEY (SupplierID) REFERENCES filborn_supplier.supplier(SupplierID),
        FOREIGN KEY (ExpensesID) REFERENCES filborn_daily_expenses.dailyexpenses_2024_01(ExpensesID)
    )";

    if ($conn->query($createTableQuery) === TRUE) {
        echo "Table '$projectNameSanitized' created successfully.";
    } else {
        echo "Error creating table: " . $conn->error;
    }
} else {
    echo "Table '$projectNameSanitized' already exists.";
}

// Close the connection
$conn->close();
?>
