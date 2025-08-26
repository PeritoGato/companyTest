<?php
// Include database connection
include 'db_connection.php'; // Path to your db_connection.php file

// Check if the form was submitted via POST
if (isset($_POST['update'])) {
    // Retrieve the form data
    $supplierID = $_POST['supplierID'];
    $supplierName = $_POST['supplierName'];
    $supplierTIN = $_POST['supplierTIN'];
    $supplierAddress = $_POST['supplierAddress'];

    // Validate the input data (optional)
    if (empty($supplierID) || empty($supplierName) || empty($supplierTIN) || empty($supplierAddress)) {
        echo "<p>All fields are required. Please go back and fill out all the fields.</p>";
        exit;
    }

    // Prepare the SQL query to update the supplier record
    $updateQuery = "UPDATE supplier SET SupplierName = ?, SupplierTIN = ?, SupplierAddress = ? WHERE SupplierID = ?";
    $stmt = $conn->prepare($updateQuery);

    // Bind the parameters to the prepared statement
    $stmt->bind_param("ssss", $supplierName, $supplierTIN, $supplierAddress, $supplierID);

    // Execute the query and check for success
    if ($stmt->execute()) {
        echo "<p>Record updated successfully! <a href='supplier_details.php'>Go back to the supplier list</a></p>";
    } else {
        echo "<p>Error updating record: " . $conn->error . "</p>";
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
