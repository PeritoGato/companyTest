<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/style/main-pages.css">
</head>
<body>
    <div class="navbar-wrapper">
        <nav>
            <ul>
                <li><a href="../Home/home.php">Home</a></li>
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
                    <li><a href="../../reports/project_monitoring/project_monitoring_report.php">Project Monitoring Report</a></li>
                        <li><a href="../../reports/daily_expenses/daily_expenses_report.php">Daily Expenses Report</a></li>
                        <li><a href="../../reports/project_expenses/project_expenses_report.php">Project Expenses Report</a></li>
                        <li><a href="../../reports/supplier/supplier_details.php">Supplier Details</a></li>
                        <li><a href="../../reports/payroll/payroll_summary.php">Payroll Summary</a></li>
                    </ul>
                </li>
                <li><a href="../Employees/employees.php">Employees</a></li>
                <li><a href="../About/about.php">About</a></li>
            </ul>
        </nav> 
    </div>   

    <header>
        <h1>Employee Directory</h1>
    </header>
    <main>
        <section>
            <h2>Organizational Chart</h2>
            <p>Details about employees can be added here. This section can also include tools to manage employee roles or responsibilities.</p>
        </section>
        <section>
            <h2>Team Members</h2>
            <ul>
                <li>John Doe - Project Manager</li>
                <li>Jane Smith - Financial Analyst</li>
                <li>Michael Brown - Software Engineer</li>
            </ul>
        </section>
    </main>
</body>
</html>
