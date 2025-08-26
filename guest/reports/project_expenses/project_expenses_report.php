<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

// Get database connection parameters
$dbParams = DatabaseConfig::getConnectionParams();
$db_project = 'filborn_project_expenses';
$db_supplier = 'filborn_supplier';

try {
    // Establish connections
    $conn1 = new PDO("mysql:host={$dbParams['host']};dbname=$db_project", $dbParams['username'], $dbParams['password']);
    $conn1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn2 = new PDO("mysql:host={$dbParams['host']};dbname=$db_supplier", $dbParams['username'], $dbParams['password']);
    $conn2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all table names from the project database
    $tableQuery = $conn1->query("SHOW TABLES");
    $tables = $tableQuery->fetchAll(PDO::FETCH_COLUMN);

    // Pagination variables
    $limit = 10; // Limit of tables per page
    $totalTables = count($tables);
    $totalPages = ceil($totalTables / $limit);
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $currentPage = max(1, min($currentPage, $totalPages)); // Ensure valid page number

    // Calculate offset
    $offset = ($currentPage - 1) * $limit;
    $tablesToDisplay = array_slice($tables, $offset, $limit);

    $projects = [];

    // Loop through each table to fetch records
    foreach ($tablesToDisplay as $table) {
        $sql = "
            SELECT 
                '$table' AS TableName,
                pe.ProjectID, pe.ProjectName, pe.ProjectDate, pe.ItemDescription,
                pe.SupplierID, pe.Amount, pe.VAT,
                s.SupplierName, s.SupplierTIN
            FROM $table pe
            LEFT JOIN $db_supplier.supplier s ON pe.SupplierID = s.SupplierID
        ";
        $stmt = $conn1->prepare($sql);

        try {
            $stmt->execute();
            $projects[$table] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error querying table $table: " . $e->getMessage() . "<br>";
        }
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Expenses Report</title>
    <link rel="stylesheet" href="../../../assets/style/table.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar-wrapper">
        <nav>
            <ul>
                <li><a href="../../main/Home/home.php">Home</a></li>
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

    <!-- BODY CONTAINER -->
    <div class="body-container">
        <!-- REPORT PANE -->
        <aside class="report-pane">
            <h2>REPORTS</h2>
            <ul>            
                <li>
                    <a href="../project_monitoring/project_monitoring_report.php">
                        <img src="../../../assets/imgs/icons/monitor.png" alt="Monitor Icon" />
                        <span class="link-text">Project Monitoring</span>
                    </a>
                </li>
                    <li>
                    <a href="../daily_expenses/daily_expenses_report.php">
                        <img src="../../../assets/imgs/icons/daily.png" alt="Daily Expenses Icon" /> 
                        <span class="link-text">Daily Expenses</span>
                    </a>
                </li>
                    <li>
                    <a href="../project_expenses/project_expenses_report.php">
                        <img src="../../../assets/imgs/icons/project_expenses.png" alt="Project Expenses Icon" />
                        <span class="link-text">Project Expenses</span>
                    </a>
                </li>
                <li>
                    <a href="../supplier/supplier_details.php">
                        <img src="../../../assets/imgs/icons/supplier.png" alt="Supplier Icon" />
                        <span class="link-text">Supplier Details
                        </span>
                    </a>
                </li>
                <li>
                    <a href="../payroll/payroll_summary.php">
                        <img src="../../../assets/imgs/icons/payroll.png" alt="Payroll Icon" />
                        <span class="link-text">Payroll Summary
                        </span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- TABLES -->
        <section class="table-container">
            <h2>Project Expenses Report</h2>

            <table>
                <thead>
                    <tr>
                        <th>Project</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $tableName => $records): ?>
                        <!-- Convert "string_string" to "STRING: String" -->
                        <?php 
                        $parts = explode('_', $tableName); // Split the string by underscore
                        $formattedTableName = strtoupper($parts[0]) . ': ' . ucfirst(strtolower($parts[1])); 
                        ?>
                        <!-- Collapsible Row for Table -->
                        <tr class="collapsible-row">
                            <td><?= htmlspecialchars($formattedTableName) ?></td>
                        </tr>
                        <!-- Hidden Content Row for Records -->
                        <tr class="collapsible-content" style="display:none;">
                            <td colspan="5">
                                <table>
                                    <tr class="collapsible-head">
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Item Description</th>
                                        <th>Supplier</th>
                                        <th>TIN</th>
                                        <th>Amount</th>
                                        <th>VAT</th>
                                    </tr>
                                    <tbody>
                                        <?php foreach ($records as $record): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($record['ProjectID']) ?></td>
                                                <td><?= htmlspecialchars($record['ProjectName']) ?></td>
                                                <td><?= htmlspecialchars((new DateTime($record['ProjectDate']))->format('d F Y')) ?></td>
                                                <td><?= htmlspecialchars($record['ItemDescription']) ?></td>
                                                <td><?= htmlspecialchars($record['SupplierName']) ?></td>
                                                <td><?= htmlspecialchars($record['SupplierTIN']) ?></td>
                                                <td><?= '₱' . number_format($record['Amount'], 2) ?></td>
                                                <td><?= '₱' . number_format($record['VAT'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>">&laquo; Previous</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../../../assets/scripts/sort.js"></script>
    <script src="../../../assets/scripts/collapsible.js"></script>
</body>
</html>