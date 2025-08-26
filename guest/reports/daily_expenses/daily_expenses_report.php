<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Expenses Report</title>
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
            <h2>Daily Expenses Report</h2>
            <div class="summary">
                <?php include 'fetch_summary.php'; ?>
            </div>
            <table id="daily-expenses-table">
                <thead>
                    <tr>
                        <!-- <th scope="col">ID</th> -->
                        <th scope="col">Date</th>
                        <th scope="col">Particulars</th>
                        <th scope="col  ">Supplier</th>
                        <th scope="col">TIN</th>
                        <th scope="col">Address</th>
                        <th scope="col">Amount</th>
                        <th scope="col">VAT</th>
                        <th scope="col">Project</th>
                    </tr>
                </thead>
                <tbody>
                    <?php include 'fetch_daily_expenses.php'; ?>
                </tbody>
            </table>
            <div class="pagination">
                <?php include 'pagination.php'; ?>
            </div>
        </section>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../../../assets/scripts/sort.js"></script>
    <script src="../../../assets/scripts/sidebar.js"></script>
</body>
</html>