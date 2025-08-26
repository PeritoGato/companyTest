<?php
// Include connection to database
include 'db_connection.php';

// Set the number of records to display per page
$records_per_page = 10;

// Get the current page number from the query string, default to page 1
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Calculate the starting record for the query
$offset = ($current_page - 1) * $records_per_page;

// Fetch the total number of records
$total_records_query = "SELECT COUNT(*) AS total FROM payroll_2024";
$total_records_result = $conn->query($total_records_query);
$total_records = $total_records_result->fetch_assoc()['total'];

// Calculate the total number of pages
$total_pages = ceil($total_records / $records_per_page);

// Fetch the records for the current page
$sql = "SELECT ProjectID, January15, January30, February15, February30, March15, March30, April15, April30,
        May15, May30, June15, June30, July15, July30, August15, August30, September15, September30, October15, October30, 
        November15, November30, December15, December30, TotalPayroll
        FROM payroll_2024
        LIMIT $offset, $records_per_page";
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
                    </tr>
                </thead>
                <tbody>
                    <?php include 'fetch_payroll.php'; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?= $current_page - 1 ?>">&laquo; Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="<?= $i == $current_page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../../../assets/scripts/sort.js"></script>
    <script src="edit_payroll.js"></script>
</body>
</html>
