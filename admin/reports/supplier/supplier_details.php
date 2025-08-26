<?php
// Include database connection
include 'db_connection.php'; // Path to your db_connection.php file

// Check if the form is submitted for an update
if (isset($_POST['update'])) {
    $supplierID = $_POST['supplierID'];
    $supplierName = $_POST['supplierName'];
    $supplierTIN = $_POST['supplierTIN'];
    $supplierAddress = $_POST['supplierAddress'];

    // Debugging: Check if values are being posted correctly
    // Uncomment the lines below to debug
    // echo "ID: $supplierID, Name: $supplierName, TIN: $supplierTIN, Address: $supplierAddress";

    // Update query
    $updateQuery = "UPDATE supplier SET SupplierName = ?, SupplierTIN = ?, SupplierAddress = ? WHERE SupplierID = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ssss", $supplierName, $supplierTIN, $supplierAddress, $supplierID);

    // Execute the query and check if it's successful
    if ($stmt->execute()) {
        echo "<p>Record updated successfully!</p>";
    } else {
        echo "<p>Error updating record: " . $conn->error . "</p>";
    }
}

// Fetch data from the supplier table
$sql = "SELECT SupplierID, SupplierName, SupplierTIN, SupplierAddress FROM supplier";
$result = $conn->query($sql);

// Check if there are any rows
if ($result->num_rows > 0) {
    // Start building the table rows dynamically
    $tableRows = '';
    while ($row = $result->fetch_assoc()) {
        $supplierID = htmlspecialchars($row['SupplierID']);
        $supplierName = htmlspecialchars($row['SupplierName']);
        $supplierTIN = htmlspecialchars($row['SupplierTIN']);
        $supplierAddress = htmlspecialchars($row['SupplierAddress']);

        $tableRows .= "<tr id='row-$supplierID'>
            <form method='POST' action='supplier_details.php'>
                <td><input type='text' name='supplierID' value='$supplierID' readonly></td>
                <td><input type='text' name='supplierName' value='$supplierName' readonly></td>
                <td><input type='text' name='supplierTIN' value='$supplierTIN' readonly></td>
                <td><input type='text' name='supplierAddress' value='$supplierAddress' readonly></td>
                <td>
                    <button type='button' class='edit-btn' data-row-id='$supplierID'>Edit</button>
                    <button type='submit' name='update' class='update-btn' data-row-id='$supplierID' style='display:none;'>Update</button>
                    <button type='button' class='cancel-btn' data-row-id='$supplierID' style='display:none;'>Cancel</button>
                </td>
            </form>
        </tr>";
    }
} else {
    $tableRows = "<tr><td colspan='5'>No suppliers found.</td></tr>";
}

// Close the database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Table</title>
    <link rel="stylesheet" href="../../../assets/style/table.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enable editing of rows
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const rowId = this.dataset.rowId;
                    const row = document.querySelector(`#row-${rowId}`);
                    row.querySelectorAll('input').forEach(input => input.removeAttribute('readonly'));
                    row.querySelector('.edit-btn').style.display = 'none';
                    row.querySelector('.update-btn').style.display = 'inline-block';
                    row.querySelector('.cancel-btn').style.display = 'inline-block';
                });
            });

            // Cancel editing
            document.querySelectorAll('.cancel-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const rowId = this.dataset.rowId;
                    const row = document.querySelector(`#row-${rowId}`);
                    row.querySelectorAll('input').forEach(input => input.setAttribute('readonly', 'readonly'));
                    row.querySelector('.edit-btn').style.display = 'inline-block';
                    row.querySelector('.update-btn').style.display = 'none';
                    row.querySelector('.cancel-btn').style.display = 'none';
                });
            });
        });
    </script>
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
        <h2>Supplier Table</h2>
        <table id="supplier-table">
            <thead>
                <tr>
                    <th>SupplierID</th>
                    <th>Name</th>
                    <th>TIN</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php echo $tableRows; ?>
            </tbody>
        </table>
    </section>
</body>
</html>