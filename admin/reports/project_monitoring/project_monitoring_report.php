<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Retrieve Project Name and Budget from GET parameters
$projectName = isset($_GET['project']) ? urldecode($_GET['project']) : null;
$projectBudget = isset($_GET['budget']) ? urldecode($_GET['budget']) : null;

// Establish database connections using centralized config
try {
    $conn1 = DatabaseConfig::getPDOConnection('project_monitoring');
    $conn2 = DatabaseConfig::getPDOConnection('expense_details');

    // Query to retrieve data from `projectmonitoring_2024`
    $sql1 = "SELECT * FROM projectmonitoring_2024";
    $stmt1 = $conn1->prepare($sql1);
    $stmt1->execute();
    $projects = $stmt1->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Monitoring Report</title>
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
        <h2>Report Table</h2>

        <?php if ($projectName && $projectBudget): ?>
            <div>
                <h3>Project: <?php echo htmlspecialchars($projectName); ?></h3>
                <p>Original Budget: <?php echo htmlspecialchars($projectBudget); ?></p>
            </div>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <?php
                // Retrieve the ExpensesID from the current project
                $expensesID = $project['ExpensesID'];

                // Query to get data from `expense_details` based on ExpensesID
                $sql2 = "SELECT * FROM expense_details WHERE ExpensesID = :ExpensesID";
                $stmt2 = $conn2->prepare($sql2);
                $stmt2->bindParam(':ExpensesID', $expensesID, PDO::PARAM_INT);
                $stmt2->execute();
                $expenseDetails = $stmt2->fetch(PDO::FETCH_ASSOC);
            ?>

            <div class="report-item" <?php if ($projectName && $project == $projectName) echo 'style="border: 2px solid red;"'; ?>>

            <table>
                <thead>
                    <tr><th colspan="6"><?= $project['ReportID'] . ": " . $project['ReportDescription'] ?></th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><b>Project/Client</b></td>
                        <td><b>Date Start</b></td>
                        <td><b>Date Finish</b></td>
                        <td><b>Accomplishment</b></td>
                        <td><b>Remarks</b></td>
                    </tr>
                    <tr>
                        <td><?= $project['ProjectID'] ?></td>
                        <td><?= $project['DateStart'] ?></td>
                        <td><?= $project['DateFinish'] ?></td>
                        <td><?= $project['Accomplishment'] ?></td>
                        <td><?= $project['Remarks'] ?></td>
                    </tr>
                    <tr>
                        <td><b>Contracted Amount</b></td>
                        <td><b>Tax Amount</b></td>
                        <td><b>Amount Collected</b></td>
                        <td><b>Balance to Collect</b></td>
                    </tr>
                    <tr>
                        <td><?= $project['ContractedAmount'] ?></td>
                        <td><?= $project['TaxAmount'] ?></td>
                        <td><?= $project['AmountCollected'] ?></td>
                        <td><?= $project['BalanceToBeCollected'] ?></td>
                    </tr>
                </tbody>
            </table>

            <table>
                <thead><tr><th colspan="4">Expense Details</th></tr></thead>
                <tbody>
                    <?php
                        // Assuming the expense details are named consistently as 'ExpenseType1', 'Amount1', etc.
                        $expense_keys = array_keys($expenseDetails);
                        $num_expenses = count($expense_keys);

                        for ($i = 0; $i < $num_expenses; $i += 2):
                            $expense_type_1 = $expense_keys[$i];
                            $amount_1 = $expenseDetails[$expense_type_1] ?? 'N/A';

                            $expense_type_2 = ($i + 1 < $num_expenses) ? $expense_keys[$i + 1] : '';
                            $amount_2 = ($i + 1 < $num_expenses) ? $expenseDetails[$expense_type_2] ?? 'N/A' : '';
                    ?>
                            <tr>
                                <td><b><?= ucwords(str_replace('_', ' ', $expense_type_1)) ?></b></td>
                                <td><?= $amount_1 ?></td>
                                <td><b><?= ucwords(str_replace('_', ' ', $expense_type_2)) ?></b></td>
                                <td><?= $amount_2 ?></td>
                            </tr>
                    <?php endfor; ?>
                    <tr>
                        <td><b>Total Expenses</b></td>
                        <td><?= $project['TotalExpenses'] ?></td>
                        <td><b>Profit</b></td>
                        <td><?= $project['Profit'] ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="action-button">
                <a href="project_monitoring_edit.php?ReportID=<?= $project['ReportID'] ?>" class="edit-btn">Edit</a>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
</body>
</html>