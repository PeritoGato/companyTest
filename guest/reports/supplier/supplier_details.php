<?php
// Include database connection
include 'db_connection.php'; // Path to your db_connection.php file

// Pagination variables
$limit = 10; // Number of records per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1; // Current page
$offset = ($page - 1) * $limit; // Calculate offset for SQL query

// Fetch total number of records
$totalRecordsQuery = "SELECT COUNT(*) AS total FROM supplier";
$totalRecordsResult = $conn->query($totalRecordsQuery);
$totalRecords = $totalRecordsResult->fetch_assoc()['total'];

// Calculate total pages
$totalPages = ceil($totalRecords / $limit);

// Fetch paginated data from the supplier table
$sql = "SELECT SupplierID, SupplierName, SupplierTIN, SupplierAddress FROM supplier LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Check if there are any rows
if ($result->num_rows > 0) {
    // Start building the table rows dynamically
    $tableRows = '';
    while ($row = $result->fetch_assoc()) {
        $supplierID = htmlspecialchars($row['SupplierID']);
        $supplierName = htmlspecialchars($row['SupplierName']);
        $supplierTIN = htmlspecialchars($row['SupplierTIN']);
        $supplierAddress = htmlspecialchars($row['SupplierAddress']);

        $tableRows .= "<tr id='row-$supplierID'>
            <form method='POST' action='supplier_details.php'>
                <td>$supplierName</td>
                <td>$supplierTIN</td>
                <td>$supplierAddress</td>
            </form>
        </tr>";
    }
} else {
    $tableRows = "<tr><td colspan='5'>No suppliers found.</td></tr>";
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Table</title>
    <link rel="stylesheet" href="../../../assets/style/table.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enable editing of rows
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const rowId = this.dataset.rowId;
                    const row = document.querySelector(`#row-${rowId}`);
                    row.querySelectorAll('input').forEach(input => input.removeAttribute('readonly'));
                    row.querySelector('.edit-btn').style.display = 'none';
                    row.querySelector('.update-btn').style.display = 'inline-block';
                    row.querySelector('.cancel-btn').style.display = 'inline-block';
                });
            });

            // Cancel editing
            document.querySelectorAll('.cancel-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const rowId = this.dataset.rowId;
                    const row = document.querySelector(`#row-${rowId}`);
                    row.querySelectorAll('input').forEach(input => input.setAttribute('readonly', 'readonly'));
                    row.querySelector('.edit-btn').style.display = 'inline-block';
                    row.querySelector('.update-btn').style.display = 'none';
                    row.querySelector('.cancel-btn').style.display = 'none';
                });
            });
        });
    </script>
</head>
<body>
    <div class="navbar-wrapper">
        <nav>
            <ul>
                <li><a href="../../main/Home/home.php">Home</a></li>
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

    <!-- BODY CONTAINER -->
    <div class="body-container">
        <!-- REPORT PANE -->
        <aside class="report-pane">
            <h2>REPORTS</h2>
            <ul>            
                <li>
                    <a href="../project_monitoring/project_monitoring_report.php">
                        <img src="../../../assets/imgs/icons/monitor.png" alt="Monitor Icon" />
                        <span class="link-text">Project Monitoring</span>
                    </a>
                </li>
                    <li>
                    <a href="../daily_expenses/daily_expenses_report.php">
                        <img src="../../../assets/imgs/icons/daily.png" alt="Daily Expenses Icon" /> 
                        <span class="link-text">Daily Expenses</span>
                    </a>
                </li>
                    <li>
                    <a href="../project_expenses/project_expenses_report.php">
                        <img src="../../../assets/imgs/icons/project_expenses.png" alt="Project Expenses Icon" />
                        <span class="link-text">Project Expenses</span>
                    </a>
                </li>
                <li>
                    <a href="../supplier/supplier_details.php">
                        <img src="../../../assets/imgs/icons/supplier.png" alt="Supplier Icon" />
                        <span class="link-text">Supplier Details
                        </span>
                    </a>
                </li>
                <li>
                    <a href="../payroll/payroll_summary.php">
                        <img src="../../../assets/imgs/icons/payroll.png" alt="Payroll Icon" />
                        <span class="link-text">Payroll Summary
                        </span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- TABLES -->
        <section class="table-container">
            <h2>Supplier Table</h2>
            <table id="supplier-table">
                <thead>
                    <tr>
                        <!-- <th>SupplierID</th> -->
                        <th>Name</th>
                        <th>TIN</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php echo $tableRows; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
    
    <!-- JAVASCRIPT -->
    <script src="../../../assets/scripts/sort.js"></script>
    <script src="../../../assets/scripts/collapsible.js"></script>
</body>
</html>