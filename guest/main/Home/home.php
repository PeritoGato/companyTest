<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../../../assets/style/main-pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar-wrapper">
        <nav>
            <ul>
                <li><a href="../Home/home.php">Home</a></li>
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
                <li>Track daily and project expenses</li>
                <li>Manage payroll and supplier information</li>
                <li>Generate reports for monitoring progress</li>
            </ul>
        </section>
    </main>
</body>
</html>