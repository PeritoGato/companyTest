<?php
// Database connection
$conn_project = new mysqli('localhost', 'root', '', 'filborn_project_monitoring');
$conn_expenses = new mysqli('localhost', 'root', '', 'filborn_expensedetails');

// Check connection
if ($conn_project->connect_error || $conn_expenses->connect_error) {
    die("Connection failed: " . $conn_project->connect_error . " / " . $conn_expenses->connect_error);
}

// Initialize variables
$reportID = $_GET['ReportID'] ?? null;
$project_data = [];
$expense_data = [];

// Fetch record details if ReportID is set
if ($reportID) {
    // Fetch project data
    $sql_project = "SELECT * FROM projectmonitoring_2024 WHERE ReportID = '$reportID'";
    $result_project = $conn_project->query($sql_project);
    if ($result_project->num_rows > 0) {
        $project_data = $result_project->fetch_assoc();
    }

    // Fetch expense data
    $expensesID = $project_data['ExpensesID'];
    $sql_expenses = "SELECT * FROM expense_details WHERE ExpensesID = '$expensesID'";
    $result_expenses = $conn_expenses->query($sql_expenses);
    if ($result_expenses->num_rows > 0) {
        $expense_data = $result_expenses->fetch_assoc();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportDescription = $_POST['ReportDescription'];
    $projectID = $_POST['ProjectID'];
    $dateStart = $_POST['DateStart'];
    $dateFinish = $_POST['DateFinish'];
    $accomplishment = $_POST['Accomplishment'];
    $remarks = $_POST['Remarks'];
    $contractedAmount = $_POST['ContractedAmount'];
    $taxAmount = $_POST['TaxAmount'];
    $amountCollected = $_POST['AmountCollected'];
    $balanceToBeCollected = $_POST['BalanceToBeCollected'];
    $totalExpenses = $_POST['TotalExpenses'];
    $profit = $_POST['Profit'];

    // Update project data
    $sql_update_project = "UPDATE projectmonitoring_2024 SET 
        ReportDescription = '$reportDescription', 
        ProjectID = '$projectID', 
        DateStart = '$dateStart', 
        DateFinish = '$dateFinish', 
        Accomplishment = '$accomplishment', 
        Remarks = '$remarks', 
        ContractedAmount = '$contractedAmount', 
        TaxAmount = '$taxAmount', 
        AmountCollected = '$amountCollected', 
        BalanceToBeCollected = '$balanceToBeCollected', 
        TotalExpenses = '$totalExpenses', 
        Profit = '$profit' 
        WHERE ReportID = '$reportID'";
    $conn_project->query($sql_update_project);

    // Update expense data
    foreach ($expense_data as $key => $value) {
        if (isset($_POST[$key])) {
            $expense_data[$key] = $_POST[$key];
        }
    }

    $sql_update_expenses = "UPDATE expense_details SET ";
    foreach ($expense_data as $key => $value) {
        $sql_update_expenses .= "$key = '$value', ";
    }
    $sql_update_expenses = rtrim($sql_update_expenses, ", ") . " WHERE ExpensesID = '$expensesID'";
    $conn_expenses->query($sql_update_expenses);

    // Redirect back to the main page
    header("Location: project_monitoring_report.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record</title>
    <link rel="stylesheet" href="../../../assets/style/table.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
            background-color: #f9f9f9;
            color: #333;
        }
        form {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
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

    <h1>Edit Record</h1>
    <form method="POST">
        <h2>Project Details</h2>
        <label for="ReportDescription">Report Description:</label>
        <textarea id="ReportDescription" name="ReportDescription"><?= $project_data['ReportDescription'] ?? '' ?></textarea>

        <label for="ProjectID">Project/Client:</label>
        <input type="text" id="ProjectID" name="ProjectID" value="<?= $project_data['ProjectID'] ?? '' ?>">

        <label for="DateStart">Date Start:</label>
        <input type="date" id="DateStart" name="DateStart" value="<?= $project_data['DateStart'] ?? '' ?>">

        <label for="DateFinish">Date Finish:</label>
        <input type="date" id="DateFinish" name="DateFinish" value="<?= $project_data['DateFinish'] ?? '' ?>">

        <label for="Accomplishment">Accomplishment:</label>
        <textarea id="Accomplishment" name="Accomplishment"><?= $project_data['Accomplishment'] ?? '' ?></textarea>

        <label for="Remarks">Remarks:</label>
        <textarea id="Remarks" name="Remarks"><?= $project_data['Remarks'] ?? '' ?></textarea>

        <label for="ContractedAmount">Contracted Amount:</label>
        <input type="number" id="ContractedAmount" name="ContractedAmount" value="<?= $project_data['ContractedAmount'] ?? '' ?>">

        <label for="TaxAmount">Tax Amount:</label>
        <input type="number" id="TaxAmount" name="TaxAmount" value="<?= $project_data['TaxAmount'] ?? '' ?>">

        <label for="AmountCollected">Amount Collected:</label>
        <input type="number" id="AmountCollected" name="AmountCollected" value="<?= $project_data['AmountCollected'] ?? '' ?>">

        <label for="BalanceToBeCollected">Balance to Collect:</label>
        <input type="number" id="BalanceToBeCollected" name="BalanceToBeCollected" value="<?= $project_data['BalanceToBeCollected'] ?? '' ?>">

        <label for="TotalExpenses">Total Expenses:</label>
        <input type="number" id="TotalExpenses" name="TotalExpenses" value="<?= $project_data['TotalExpenses'] ?? '' ?>">

        <label for="Profit">Profit:</label>
        <input type="number" id="Profit" name="Profit" value="<?= $project_data['Profit'] ?? '' ?>">

        <h2>Expense Details</h2>
        <?php foreach ($expense_data as $key => $value): ?>
            <label for="<?= $key ?>"><?= ucwords(str_replace('_', ' ', $key)) ?>:</label>
            <input type="text" id="<?= $key ?>" name="<?= $key ?>" value="<?= $value ?>">
        <?php endforeach; ?>

        <button type="submit">Save Changes</button>
    </form>
</body>
</html>
