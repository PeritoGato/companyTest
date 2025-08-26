<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Expenses Report</title>
    <!-- <link rel="stylesheet" href="daily_expenses.css"> -->
    <link rel="stylesheet" href="../../../assets/style/forms.css">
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
    </div>

    <div class="form-container">
        <h1>Daily Expenses Report</h1>
        <form id="expenses-form" action="submit_daily.php" method="POST">
            <div class="form-group">
                <label for="expenses-id">Expenses ID</label>
                <input type="text" id="expenses-id" name="expenses-id" readonly>
            </div>

            <div class="form-group">
                <label for="project-name">Project Name</label>
                <input type="text" id="project-name" name="project-name" list="projects">
                <datalist id="projects">
                    <option value="Project A">
                    <option value="Project B">
                    <option value="Project C">
                </datalist>
            </div>

            <div class="form-group">
                <label for="report-description">Report Description</label>
                <textarea id="report-description" name="report-description"></textarea>
            </div>

            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date">
            </div>

            <div class="form-group">
                <label for="particulars">Particulars</label>
                <input type="text" id="particulars" name="particulars">
            </div>

            <div class="form-group">
                <label for="existing-supplier">Existing Supplier?</label>
                <input type="checkbox" id="existing-supplier" name="existing-supplier">
            </div>

            <div id="supplier-details">
                <div class="form-group">
                    <label for="account-type">Account Type</label>
                    <input type="text" id="account-type" name="account-type">
                </div>

                <div class="form-group" id="tin-group">
                    <label for="tin">TIN</label>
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

                <div class="form-group">
                    <label for="address">Address</label>
                    <div class="tin-inputs">
                        <textarea id="address" name="address"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="cashout">CashOut</label>
                <input type="number" id="cashout" name="cashout" step="0.01">
            </div>

            <div class="form-group">
                <label for="expenses-type">Expenses Type</label>
                <select id="expenses-type" name="expenses-type">
                    <option value="" disabled selected>Select the type of expenses</option>
                    <option value="Material Cost / Rental of Scaffolds">Material Cost / Rental of Scaffolds / Tools & Equipments</option>
                    <option value="Coil Breakdown">Coil Breakdown</option>
                    <option value="Company Outing / 13th Month">Company Outing / 13th Month</option>
                    <option value="Mandatories">Mandatories</option>
                    <option value="Equipment / Power Tools">Equipment / Power Tools</option>
                    <option value="Diesel / Tollgate / New Vehicles / Machine">Diesel / Tollgate / Machine / New Vehicles / Vehicle Registration</option>
                    <option value="Equipment Maintenance">Equipments / Vehicle & Tools Maintenance / Calibration</option>
                    <option value="Subcon Project / Payment / Supplier">Subcon Project / Payment / Supplier</option>
                    <option value="House Rentals">House Rentals / Utilities / Maintenance</option>
                    <option value="Others (Meal, PF, Load, Drawings, Seminars, Permits, Const. Fee)">Uniforms / PPE's / Medical Expenses / Medicines / Insurance / IDs</option>
                </select>
            </div>

            <button type="submit">Submit Report</button>
        </form>
    </div>

    <script src="daily_expenses.js"></script>
</body>
</html>