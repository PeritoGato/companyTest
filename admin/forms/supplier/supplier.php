<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier</title>
    <link rel="stylesheet" href="supplier.css">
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
        <h1>New Supplier</h1>
        <form id="supplier-form" action="submit_supplier.php" method="POST">

        <div class="form-group">
            <label for="supplier-id">Supplier ID:</label>
            <input type="text" id="supplier-id" name="supplier-id" readonly>
        </div>

        <div class="form-group">
            <label for="supplier-name">Supplier Name:</label>
            <input type="text" id="supplier-name" name="supplier-name">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <div class="tin-inputs">
                <textarea id="supplier-address" name="supplier-address"></textarea>
            </div>
        </div>

        <div class="form-group" id="tin-group">
            <label for="tin">Tax Identification Number (TIN):</label>
            <div class="tin-inputs">
                <input type="number" id="tin1" name="tin1" maxlength="3" placeholder="XXX" />
                <span>-</span>
                <input type="number" id="tin2" name="tin2" maxlength="3" placeholder="XXX" />
                <span>-</span>
                <input type="number" id="tin3" name="tin3" maxlength="3" placeholder="XXX" />
                <span>-</span>
                <input type="number" id="tin4" name="tin4" maxlength="5" placeholder="XXXXX" />
            </div>
        </div>        

            <button type="submit">Submit Report</button>
        </form>
    </div>

    <script src="supplier.js"></script>
</body>
</html>
