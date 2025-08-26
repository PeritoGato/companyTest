<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Replace with your MySQL username
$password = "";     // Replace with your MySQL password
$dbname = "filborn_project_monitoring";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to retrieve data
$sql = "SELECT ReportDescription, ContractedAmount FROM projectmonitoring_2024";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../../../assets/style/main-pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
            <img src="../../../assets/imgs/filborn-logo.png" alt="Logo">
        </div>

    <div class="sidebar-section">
        <ul class="sidebar-menu">
        <li>
            <a href="../../main/Home/home.php">
                <img src="../../../assets/imgs/icons/home.png" alt="" class="menu-icon">
                Home    
            </a>
        </li>

        <div class="sidebar-section">
        <div class="sidebar-section-title">Reports</div>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">Add Reports <span class="arrow">▼</span></a>
            <ul class="dropdown-menu">
                <li><a href="../../reports/project_monitoring/project_monitoring_report.php">Project Monitoring Report</a></li>
                <li><a href="../../reports/daily_expenses/daily_expenses_report.php">Daily Expenses Report</a></li>
                <li><a href="../../reports/project_expenses/project_expenses_report.php">Project Expenses Report</a></li>
                <li><a href="../../reports/supplier/supplier_details.php">Supplier Details</a></li>
                <li><a href="../../forms/payroll/payroll.php">Payroll Summary</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">View Reports <span class="arrow">▼</span></a>
            <ul class="dropdown-menu">
                <li><a href="../report/report.php">Project Monitoring Report</a></li>
                <li><a href="../daily_expenses/daily_expenses_report.php">Daily Expenses Report</a></li>
                <li><a href="../project_expenses/project_expenses_report.php">Project Expenses Report</a></li>
                <li><a href="../supplier/supplier_details.php">Supplier Details</a></li>
                <li><a href="../payroll/payroll.php">Payroll Summary</a></li>
            </ul>
        </li>
        <li>
                <a href="../../login/login.php"class="logout-button" id="logoutButton">
                    <img src="../../../assets/imgs/icons/logout.png" alt="" class="menu-icon">
                    Logout
                </a>
            </li>
    </ul>
</div>
</div>
</div>
</div>  

<div class="main-wrapper">
    <header>
        <h1>Welcome to the Budget Tracker</h1>
    </header>
    
    <main>
        <section class="intro">
            <h2>Overview</h2>
            <p>This system helps track daily expenses, manage project budgets, and monitor supplier details to ensure smooth financial operations.</p>
        </section>
        <section class="features">
            <h2>Features</h2>
            <ul>
            <?php
            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    // Create a URL-friendly version of the project name
                    $projectNameURL = urlencode($row["ReportDescription"]); // URL-encode the project name
                    $projectBudget = $row["ContractedAmount"]; //get contract amount

                    $projectBudgetURL = urlencode((string)$projectBudget);

                    // Generate the link to the project monitoring page
                    $projectLink = "../../reports/project_monitoring/project_monitoring_report.php?project=" . $projectNameURL . "&budget=" . $projectBudgetURL; // Adjust path as needed


                    echo '<li style="list-style:none;">';
                    echo '<a href="' . $projectLink . '" style="text-decoration: none; color: inherit;">'; // Remove underline and inherit color
                    echo '<div class="flashcard">';
                    echo '<h3>' . htmlspecialchars($row["ReportDescription"]) . '</h3>';
                    echo '<p>Budget: ₱' . number_format($row["ContractedAmount"], 2) . '</p>'; // Format as currency //get contract amount
                    echo '</div>';
                    echo '</a>';
                    echo '</li>';
                }
            } else {
                echo "<p>No reports found.</p>";  //Message if there are no report found.
            }
            //Close the conncetion when done.
            $conn->close();
            ?>
            </ul>
            </section>
        </main>
    </div>

</div>
    <script src="../../../assets/scripts/dropmenu.js"></script>
    <script src="../../../assets/scripts/logout.js"></script>
    <script src="../../../assets/scripts/sidebar.js"></script>
</body>
</html>