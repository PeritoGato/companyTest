<?php
// Include connection to database (if not already included elsewhere)
include 'db_connection.php';  // Ensure the database connection is initialized

// Fetch payroll data
$sql = "SELECT ProjectID, January15, January30, February15, February30, March15, March30, April15, April30,
        May15, May30, June15, June30, July15, July30, August15, August30, September15, September30, October15, October30, 
        November15, November30, December15, December30, TotalPayroll FROM payroll_2024";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Table</title>
    <link rel="stylesheet" href="../../../assets/style/table.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar-wrapper">
        <nav>
            <ul>
                <li><a href="../../main/Home/home.php">Home</a></li>
                <li class="dropdown">
                    <a href="#">Add</a>
                    <ul class="dropdown-menu">
                        <li><a href="../../forms/daily_expenses/daily_expenses.php">New Daily Expenses</a></li>
                        <li><a href="../../forms/report/report.php">New Report</a></li>
                        <li><a href="../../forms/project/project_expenses.php">New Project</a></li>
                        <li><a href="../../forms/supplier/supplier.php">New Supplier</a></li>
                        <li><a href="../../forms/payroll/payroll.php">New Payroll</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#">View</a>
                    <ul class="dropdown-menu">
                    <li><a href="../project_monitoring/project_monitoring_report.php">Project Monitoring Report</a></li>
                        <li><a href="../daily_expenses/daily_expenses_report.php">Daily Expenses Report</a></li>
                        <li><a href="../project_expenses/project_expenses_report.php">Project Expenses Report</a></li>
                        <li><a href="../supplier/supplier_details.php">Supplier Details</a></li>
                        <li><a href="../payroll/payroll_summary.php">Payroll Summary</a></li>
                    </ul>
                </li>
                <li><a href="../../main/Employees/employees.php">Employees</a></li>
                <li><a href="../../main/About/about.php">About</a></li>
            </ul>
        </nav>    
    </div>

    <section class="table-container">
        <h2>Payroll Table</h2>
        <table id="payroll-table">
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Jan. 15</th>
                    <th>Jan. 31</th>
                    <th>Feb. 15</th>
                    <th>Feb. 30</th>
                    <th>Mar. 15</th>
                    <th>Mar. 30</th>
                    <th>Apr. 15</th>
                    <th>Apr. 30</th>
                    <th>May 15</th>
                    <th>May 30</th>
                    <th>June 15</th>
                    <th>June 30</th>
                    <th>July 15</th>
                    <th>July 31</th>
                    <th>Aug. 15</th>
                    <th>Aug. 30</th>
                    <th>Sept. 15</th>
                    <th>Sept. 30</th>
                    <th>Oct. 15</th>
                    <th>Oct. 31</th>
                    <th>Nov. 15</th>
                    <th>Nov. 30</th>
                    <th>Dec. 15</th>
                    <th>Dec. 31</th>
                    <th>Total Payroll</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'fetch_payroll.php'; ?>
            </tbody>
        </table>
    </section>
    <script src="edit_payroll.js"></script>
</body>
</html>
