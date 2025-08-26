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
        <h2>Daily Expenses Report</h2>
        <table id="daily-expenses-table">
            <thead>
                <tr>
                    <th>Expenses ID</th>
                    <th>Date</th>
                    <th>Particulars</th>
                    <th>Supplier</th>
                    <th>Amount</th>
                    <th>VAT</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'fetch_daily_expenses.php'; ?>
            </tbody>
        </table>
    </section>
    <script src="daily_expenses_edit.js"></script>
</body>
</html>