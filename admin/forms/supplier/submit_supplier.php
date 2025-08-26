<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "filborn_supplier";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form input
$supplierID = $_POST['supplier-id'];
$supplierName = $_POST['supplier-name'];
$tin1 = $_POST['tin1'];
$tin2 = $_POST['tin2'];
$tin3 = $_POST['tin3'];
$tin4 = $_POST['tin4'];
$supplierAddress = $_POST['supplier-address'];

// Combine TIN fields
$supplierTIN = $tin1 . '-' . $tin2 . '-' . $tin3 . '-' . $tin4;

// Step 1: Check if SupplierID exists in the payroll_2024 table
$checkQuery = "SELECT SupplierID, SupplierName FROM supplier WHERE SupplierID = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("s", $supplierID);
$stmt->execute();
$result = $stmt->get_result();

// Step 2: Handle the result
if ($result->num_rows > 0) {
    // SupplierID exists, check SupplierName
    $row = $result->fetch_assoc();
    if ($row['SupplierName'] === $supplierName) {
        // Supplier already exists
        echo "Supplier already exists with the same ID and name.";
    } else {
        // SupplierID exists but name is different, generate new SupplierID
        $newSupplierID = uniqid("SUP_"); // Generate a unique ID
        $insertQuery = "INSERT INTO supplier (SupplierID, SupplierName, SupplierTIN, SupplierAddress) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssss", $newSupplierID, $supplierName, $supplierTIN, $supplierAddress);
        if ($stmt->execute()) {
            echo "Record added with a new SupplierID.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
} else {
    // SupplierID does not exist, insert new record
    $insertQuery = "INSERT INTO supplier (SupplierID, SupplierName, SupplierTIN, SupplierAddress) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("ssss", $supplierID, $supplierName, $supplierTIN, $supplierAddress);
    if ($stmt->execute()) {
        echo "Record added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Close the connection
$stmt->close();
$conn->close();
?>