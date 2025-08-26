<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll</title>
    <link rel="stylesheet" href="payroll.css">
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
        <h2>Payroll Form</h2>
        <form id="payroll-form" action="submit_payroll.php" method="POST">
        
            <div class="form-group">
                <label for="project-name">Project Name</label>
                <input type="text" id="project-name" name="project-name" list="projects" required>
                <datalist id="projects">
                    <option value="Project A">
                    <option value="Project B">
                    <option value="Project C">
                </datalist>
            </div>

            <div class="form-group">
                <label for="payroll-month">Payroll Date:</label>
                <div class="payroll-date-inputs">
                    <select id="payroll-month" name="payroll-month" required>
                        <option value="" disabled selected>Select a month</option>
                        <option value="January">January</option>
                        <option value="February">February</option>
                        <option value="March">March</option>
                        <option value="April">April</option>
                        <option value="May">May</option>
                        <option value="June">June</option>
                        <option value="July">July</option>
                        <option value="August">August</option>
                        <option value="September">September</option>
                        <option value="October">October</option>
                        <option value="November">November</option>
                        <option value="December">December</option>
                    </select>

                    <select id="payroll-day" name="payroll-day" required>
                        <option value="" disabled selected>Select a day</option>
                        <option value="15">15</option>
                        <option value="30">30</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="payroll-amount">Amount:</label>
                <input type="number" id="payroll-amount" name="payroll-amount" step="0.01" required>
            </div>

            <button type="submit">Submit Payroll</button>
        </form>
    </div>
</body>
</html>