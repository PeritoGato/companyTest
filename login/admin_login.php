<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost"; // Replace with your server name
$username = "root";        // Replace with your database username
$password = "";            // Replace with your database password
$dbname = "filborn_account"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve data from the form
    $adminUsername = $_POST['username'] ?? null;
    $adminPassword = $_POST['password'] ?? null;

    echo "Username: " . $adminUsername . "<br>";
    echo "Password: " . $adminPassword . "<br>";

    // Check if fields are empty
    if (!$adminUsername || !$adminPassword) {
        die("Both username and password are required.");
    }

    // Sanitize inputs
    $adminUsername = $conn->real_escape_string($adminUsername);
    $adminPassword = $conn->real_escape_string($adminPassword);

    // Query the database
    $query = "SELECT * FROM admin WHERE username = '$adminUsername' AND password = '$adminPassword'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        echo "Admin login successful!";
        // Redirect to admin dashboard (uncomment in production)
        header("Location: ../admin/main/Home/home.php");
    } else {
        echo "Invalid admin credentials.";
    }
}
?>
