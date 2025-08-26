<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Get database connection parameters
$dbParams = DatabaseConfig::getConnectionParams();

// Connect to MySQL server (without specific database)
$conn = new mysqli($dbParams['host'], $dbParams['username'], $dbParams['password']);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all table names in the 'filborn_project_expenses' database
$db_project = 'filborn_project_expenses';
$conn->select_db($db_project);
$tables_query = "SHOW TABLES";
$tables_result = $conn->query($tables_query);

if ($tables_result->num_rows > 0) {
    // Fetch supplier information from the 'filborn_supplier' database
    $db_supplier = 'filborn_supplier';
    $conn->select_db($db_supplier);
    $supplier_query = "SELECT SupplierID, SupplierName, SupplierTIN FROM supplier";
    $supplier_result = $conn->query($supplier_query);

    // Cache supplier data in an associative array
    $suppliers = [];
    if ($supplier_result->num_rows > 0) {
        while ($row = $supplier_result->fetch_assoc()) {
            $suppliers[$row['SupplierID']] = [
                'SupplierName' => $row['SupplierName'],
                'SupplierTIN' => $row['SupplierTIN']
            ];
        }
    }

    // HTML Output
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Project Tables</title>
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
            <h2>Project Expenses Tables</h2>';

    // Iterate through each table in the 'filborn_project_expenses' database
    $conn->select_db($db_project);
    while ($table_row = $tables_result->fetch_array()) {
        $table_name = $table_row[0];

        echo "<h2>Table: $table_name</h2>";

        // Retrieve records from the current table
        $table_query = "SELECT * FROM $table_name";
        $table_result = $conn->query($table_query);

        if ($table_result->num_rows > 0) {
            echo '<table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>ProjectID</th>
                        <th>ProjectName</th>
                        <th>ProjectDate</th>
                        <th>ItemDescription</th>
                        <th>SupplierName</th>
                        <th>SupplierTIN</th>
                        <th>Amount</th>
                        <th>VAT</th>
                    </tr>
                </thead>
                <tbody>';

            while ($row = $table_result->fetch_assoc()) {
                $supplierID = $row['SupplierID'];
                $supplierName = isset($suppliers[$supplierID]) ? $suppliers[$supplierID]['SupplierName'] : 'Unknown';
                $supplierTIN = isset($suppliers[$supplierID]) ? $suppliers[$supplierID]['SupplierTIN'] : 'Unknown';

                echo '<tr>
                    <td>' . htmlspecialchars($row['ProjectID']) . '</td>
                    <td>' . htmlspecialchars($row['ProjectName']) . '</td>
                    <td>' . htmlspecialchars($row['ProjectDate']) . '</td>
                    <td>' . htmlspecialchars($row['ItemDescription']) . '</td>
                    <td>' . htmlspecialchars($supplierName) . '</td>
                    <td>' . htmlspecialchars($supplierTIN) . '</td>
                    <td>' . htmlspecialchars($row['Amount']) . '</td>
                    <td>' . htmlspecialchars($row['VAT']) . '</td>
                </tr>';
            }

            echo '</tbody></table><br>';
        } else {
            echo '<p>No records found in this table.</p>';
        }
    }

    echo '</section>
    </body>
    </html>';
} else {
    echo '<p>No tables found in the filborn_project_expenses database.</p>';
}

// Close the connection
$conn->close();
?>
