<?php
// Include centralized database configuration
require_once __DIR__ . '/../../../config/database.php';

try {
    // Establish connections using centralized config
    $conn1 = DatabaseConfig::getPDOConnection('project_monitoring');
    $conn2 = DatabaseConfig::getPDOConnection('expense_details');

    // Pagination variables
    $limit = 10; // Records per page
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Query to fetch total records count
    $countSql = "
        SELECT COUNT(*) 
        FROM projectmonitoring_2024 pm
        LEFT JOIN $db2.expense_details ed ON pm.ExpensesID = ed.ExpensesID
    ";
    $countStmt = $conn1->prepare($countSql);
    $countStmt->execute();
    $totalRecords = $countStmt->fetchColumn();
    $totalPages = ceil($totalRecords / $limit);

    // Search Function
    $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

    // Query to fetch project data with pagination, and include a search condition
    $sql = "
    SELECT 
        pm.*, 
        ed.MaterialCost, ed.CoilBreakdown, ed.LaborCost, ed.CompanyOuting, 
        ed.Mandatories, ed.Equipment_PowerTools, ed.1601C, ed.Vehicle, 
        ed.Maintenance_Calibration, ed.SubCon, ed.House, ed.Surety_Commission, 
        ed.Com, ed.VAT, ed.Medical_Insurance, ed.ISOCertification, ed.Others
    FROM projectmonitoring_2024 pm
    LEFT JOIN $db2.expense_details ed ON pm.ExpensesID = ed.ExpensesID
    WHERE pm.ReportDescription LIKE :searchTerm
    LIMIT :limit OFFSET :offset
    ";

    $stmt = $conn1->prepare($sql);
    $stmt->bindValue(':searchTerm', "%$searchTerm%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            <h2>Project Monitoring Report</h2>

            <!-- SEARCH BAR -->
            <div class="search-container">
                <form id="searchForm">
                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        placeholder="Search Report..."
                        value="<?= htmlspecialchars($searchTerm) ?>"
                    />
                    <button type="submit">Search</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Report</th>
                        <th>Project</th>
                        <th>Contracted Amount</th>
                        <th>Total Expenses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <!-- Collapsible Row -->
                        <tr class="collapsible-row">
                            <td><?= htmlspecialchars($project['ReportID']) ?></td>
                            <td><?= htmlspecialchars($project['ReportDescription']) ?></td>
                            <td><?= htmlspecialchars($project['ProjectID']) ?></td>
                            <td><?= '₱' . number_format($project['ContractedAmount'], 2) ?></td>
                            <td><?= '₱' . number_format($project['TotalExpenses'], 2) ?></td>
                        </tr>
                        <!-- Hidden Details Row -->
                        <tr class="collapsible-content" style="display:none;">
                            <td colspan="5">
                                <table>
                                    <tr>
                                        <td><b>Start Date</b></td>
                                        <td><?= htmlspecialchars((new DateTime($project['DateStart']))->format('d F Y')) ?></td>
                                        <td><b>Finish Date</b></td>
                                        <td><?= htmlspecialchars((new DateTime($project['DateFinish']))->format('d F Y')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><b>Accomplishment</b></td>
                                        <td><?= htmlspecialchars(rtrim($project['Accomplishment'], '1')) . '%' ?></td>
                                        <td><b>Remarks</b></td>
                                        <td><?= htmlspecialchars($project['Remarks']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><b>Tax Amount</b></td>
                                        <td><?= '₱' . number_format($project['TaxAmount'], 2) ?></td>
                                        <td><b>Amount Collected</b></td>
                                        <td><?= '₱' . number_format($project['AmountCollected'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td><b>Balance to Collect</b></td>
                                        <td><?= '₱' . number_format($project['BalanceToBeCollected'], 2) ?></td>
                                        <td><b>Profit</b></td>
                                        <td><?= '₱' . number_format($project['Profit'], 2) ?></td>
                                    </tr>
                                </table>

                                <table>
                                    <tr>
                                        <td>Material Cost</td>
                                        <td><?= '₱' . number_format($project['MaterialCost'], 2) ?></td>
                                        <td>Coil Breakdown</td>
                                        <td><?= '₱' . number_format($project['CoilBreakdown'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Labor Cost</td>
                                        <td><?= '₱' . number_format($project['LaborCost'], 2) ?></td>
                                        <td>Company Outing</td>
                                        <td><?= '₱' . number_format($project['CompanyOuting'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Mandatories</td>
                                        <td><?= '₱' . number_format($project['Mandatories'], 2) ?></td>
                                        <td>Equipment</td>
                                        <td><?= '₱' . number_format($project['Equipment_PowerTools'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>1601C</td>
                                        <td><?= '₱' . number_format($project['1601C'], 2) ?></td>
                                        <td>Vehicle</td>
                                        <td><?= '₱' . number_format($project['Vehicle'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Maintenance/Calibration</td>
                                        <td><?= '₱' . number_format($project['Maintenance_Calibration'], 2) ?></td>
                                        <td>SubCon</td>
                                        <td><?= '₱' . number_format($project['SubCon'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>House</td>
                                        <td><?= '₱' . number_format($project['House'], 2) ?></td>
                                        <td>Surety/Commission</td>
                                        <td><?= '₱' . number_format($project['Surety_Commission'], 2) ?></td>                                    
                                    </tr>
                                    <tr>
                                        <td>Com</td>
                                        <td><?= '₱' . number_format($project['Com'], 2) ?></td>
                                        <td>VAT</td>
                                        <td><?= '₱' . number_format($project['VAT'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Medical Insurance</td>
                                        <td><?= '₱' . number_format($project['Medical_Insurance'], 2) ?></td>
                                        <td>ISO Certification</td>
                                        <td><?= '₱' . number_format($project['ISOCertification'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">Others</td>
                                        <td colspan="2"><?= '₱' . number_format($project['Others'], 2) ?></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination Controls -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" <?= $i === $page ? 'class="active"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../../../assets/scripts/sort.js"></script>
    <script src="../../../assets/scripts/collapsible.js"></script>
    <script src="../../../assets/scripts/search.js"></script>
</body>
</html>