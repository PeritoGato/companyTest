<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Expenses</title>
    <link rel="stylesheet" href="project_expenses.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="../../main/Home/home.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Add</a>
                <ul class="dropdown-menu">
                    <li><a href="../daily_expenses/daily_expenses.php">New Daily Expenses</a></li>
                    <li><a href="../report/report.php">New Report</a></li>
                    <li><a href="../project/project_expenses.php">New Project</a></li>
                    <li><a href="../supplier/supplier.php">New Supplier</a></li>
                    <li><a href="../payroll/payroll.php">New Payroll</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#">View</a>
                <ul class="dropdown-menu">
                <li><a href="../../reports/project_monitoring/project_monitoring_report.php">Project Monitoring Report</a></li>
                    <li><a href="../../reports/daily_expenses/daily_expenses_report.php">Daily Expenses Report</a></li>
                    <li><a href="../../reports/project_expenses/project_expenses_report.php">Project Expenses Report</a></li>
                    <li><a href="../../reports/supplier/supplier_details.php">Supplier Details</a></li>
                    <li><a href="../../reports/payroll/payroll_summary.php">Payroll Summary</a></li>
                </ul>
            </li>
            <li><a href="../../main/Employees/employees.php">Employees</a></li>
            <li><a href="../../main/About/about.php">About</a></li>
        </ul>
    </nav>

    <div class="form-container">
        <h1>New Project</h1>
        <form id="project-form" action="submit_project.php" method="POST">
    
        <div class="form-group">
            <label for="project-name">Project Name:</label>
            <input type="text" id="project-name" name="project-name" required>
        </div>

        <button type="submit">Submit Project</button>
        </form>
    </div>

</body>
</html>
