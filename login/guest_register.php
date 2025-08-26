<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Update if a password is set for your MySQL database
$database = "filborn_account";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle guest registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    // Check if the user already exists
    $checkQuery = "SELECT * FROM guest WHERE username = '$username'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        echo "User already exists!";
    } else {
        // Insert new guest record
        $insertQuery = "INSERT INTO guest (username, password) VALUES ('$username', '$password')";

        if ($conn->query($insertQuery) === TRUE) {
            echo "Guest registered successfully!";
            header("Location: login.php");
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>