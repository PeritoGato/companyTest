<?php
// Include the database connection file
include 'connect.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $expensesId = $_POST['expenses-id'];
    $projectName = $_POST['project-name'];
    $reportDescription = $_POST['report-description'];
    $date = $_POST['date'];
    $particulars = $_POST['particulars'];
    $existingSupplier = isset($_POST['existing-supplier']) ? 1 : 0;
    $cashOut = $_POST['cashout'];
    $expensesType = $_POST['expenses-type'];

    // Retrieve the AccountType, TIN, and Address from the form (only if new supplier)
    $accountType = $_POST['account-type'];
    $tinPart1 = $_POST['tin1'];
    $tinPart2 = $_POST['tin2'];
    $tinPart3 = $_POST['tin3'];
    $tinPart4 = $_POST['tin4'];
    $address = $_POST['address'];

    // Combine the TIN parts into a single string in the format XXX-XXX-XXX-XXXXX
    $tin = $tinPart1 . '-' . $tinPart2 . '-' . $tinPart3 . '-' . $tinPart4;

    // Calculate VAT (14% of CashOut)
    $vat = $cashOut * 0.14;

    // Assume SupplierID and ProjectID are passed as part of the form for simplicity
    $supplierId = $existingSupplier ? $_POST['supplier-id'] : null;
    $projectId = $_POST['project-name'];

    // Validate that $expensesId and $projectId are not empty
    if (empty($expensesId) || empty($projectId)) {
        echo "Error: Expenses ID and Project ID cannot be empty.";
        exit(); // Exit if validation fails
    }

    // Check if the AccountType exists in the supplier table
    if (!$existingSupplier) {
        // First, check if the AccountType already exists in the 'supplier' table
        $checkSupplierQuery = "SELECT * FROM filborn_supplier.supplier WHERE SupplierName = '$accountType'";
        $result = $conn->query($checkSupplierQuery);

        // If the AccountType doesn't exist, insert it into the supplier table
        if ($result->num_rows == 0) {
            $newSupplierId =  "SUP-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
            // Generate a unique SupplierID (auto-increment will handle this)
            $insertSupplierQuery = "INSERT INTO filborn_supplier.supplier (SupplierID, SupplierName, SupplierTIN, SupplierAddress) 
                                    VALUES ('$newSupplierId', '$accountType', '$tin', '$address')";
            if ($conn->query($insertSupplierQuery) === TRUE) {
                echo "New supplier added successfully.<br>";
            } else {
                echo "Error adding supplier: " . $conn->error . "<br>";
            }
        } else {
            // If the AccountType exists, fetch the SupplierID
            $supplierData = $result->fetch_assoc();
            $supplierId = $supplierData['SupplierID'];
        }
    }

    // Insert into the dailyexpenses_2024_01 table (same as before)
    $sql = "INSERT INTO dailyexpenses_2024_01 (ExpensesID, ExpensesDate, Particulars, SupplierID, CashOut, VAT, ProjectID, ExpensesType)
            VALUES ('$expensesId', '$date', '$particulars', '$supplierId', '$cashOut', '$vat', '$projectId', '$expensesType')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully in dailyexpenses_2024_01 table.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Step 1: Clean the project name by replacing spaces with underscores and convert to lowercase
    $projectNameSanitized = strtolower(str_replace(' ', '_', $projectName));
    
    // Step 2: Check if the table with the sanitized project name already exists in the filborn_project_expenses database
    $checkTableQuery = "SELECT TABLE_NAME 
                        FROM information_schema.tables 
                        WHERE table_schema = 'filborn_project_expenses' 
                        AND table_name = '$projectNameSanitized'";

    $result = $conn->query($checkTableQuery);

    // Step 3: If the table does not exist, create it
    if ($result->num_rows == 0) {
        // Create a new table in the filborn_project_expenses database
        $createTableQuery = "CREATE TABLE filborn_project_expenses.`$projectNameSanitized` (
            ProjectID VARCHAR(255),
            ProjectName VARCHAR(255),
            ProjectDate DATE,
            ItemDescription VARCHAR(255),
            SupplierID VARCHAR(255),
            Amount DECIMAL(11, 2),
            VAT DECIMAL(11, 2),
            ExpensesID VARCHAR(255),
            FOREIGN KEY (SupplierID) REFERENCES filborn_supplier.supplier(SupplierID),
            FOREIGN KEY (ExpensesID) REFERENCES filborn_daily_expenses.dailyexpenses_2024_01(ExpensesID)
        )";

        // Execute the CREATE TABLE query
        if ($conn->query($createTableQuery) === TRUE) {
            echo "Table '$projectNameSanitized' created successfully in the filborn_project_expenses database.<br>";
        } else {
            echo "Error creating table in filborn_project_expenses: " . $conn->error . "<br>";
        }
    } else {
        echo "Table '$projectNameSanitized' already exists in the filborn_project_expenses database.<br>";
    }

    // Step 4: Insert the new record into the table (either created or already exists)
    $insertQuery = "INSERT INTO filborn_project_expenses.`$projectNameSanitized` 
                (ProjectID, ProjectName, ProjectDate, ItemDescription, SupplierID, Amount, VAT, ExpensesID)
                VALUES ('$projectId', '$projectName', '$date', '$particulars', '$supplierId', '$cashOut', '$vat', '$expensesId')";

    // Execute the insert query
    if ($conn->query($insertQuery) === TRUE) {
        echo "New record created successfully in filborn_project_expenses.<br>";
    } else {
        echo "Error inserting record into filborn_project_expenses: " . $conn->error . "<br>";
    }

    // Close the connection
    $conn->close();
}
?>
