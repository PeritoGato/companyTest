<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Report</title>
    <link rel="stylesheet" href="report.css">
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
        <h1>New Report</h1>
        <form id="report-form" action="submit_report.php" method="POST">

            <div class="form-group">
                <label for="report-id">Report ID:</label>
                <input type="text" id="report-id" name="report-id">
            </div>

            <div class="form-group">
                <label for="report-description">Report Description:</label>
                <textarea id="report-description" name="report-description"></textarea>
            </div>

            <div class="form-group">
                <label for="project-client">Project/Client:</label>
                <input type="text" id="project-client" name="project-client" required>
            </div>

            <div class="form-group">
                <label for="date-start">Date Start:</label>
                <input type="date" id="date-start" name="date-start" required>
            </div>
                
            <div class="form-group">
                <label for="date-finish">Date Finish:</label>
                <input type="date" id="date-finish" name="date-finish" required>
            </div>
                
            <div class="form-group">
                <label for="accomplishment">Accomplishment:</label>
                <input type="number" id="accomplishment" name="accomplishment" required>
            </div>
                
            <div class="form-group">
                <label for="remarks">Remarks:</label>
                <textarea id="remarks" name="remarks"></textarea>
            </div>
                
            <div class="form-group">
                <label for="contracted-amount">Contracted Amount:</label>
                <input type="number" id="contracted-amount" name="contracted-amount" step="0.01" required>
            </div>
                
            <div class="form-group">
                <label for="amount-collected">Amount Collected:</label>
                <input type="number" id="amount-collected" name="amount-collected" step="0.01" required>
            </div>
                
            <button type="submit">Submit Report</button>
        </form>
    </div>
</body>
</html>
