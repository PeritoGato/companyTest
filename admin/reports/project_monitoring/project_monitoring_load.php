<?php
// Include the database connection file
include('db_connection.php'); // Ensure this path is correct

// Query the first database (filborn_project_monitoring)
try {
    $sql1 = "SELECT * FROM projectmonitoring_2024";
    $stmt1 = $conn1->prepare($sql1);  // Use $conn1 instead of $pdo
    $stmt1->execute();
    $projects = $stmt1->fetchAll(PDO::FETCH_ASSOC);
    
    // Use $projects for further processing and display on the page
    if ($projects) {
        foreach ($projects as $project) {
            // Process each project (example: display the data in a table)
            echo "<tr>";
            echo "<td>" . $project['id'] . "</td>";
            echo "<td>" . $project['description'] . "</td>";
            echo "<td>" . $project['start_date'] . "</td>";
            echo "<td>" . $project['end_date'] . "</td>";
            echo "<td><a href='edit_project.php?id=" . $project['id'] . "'>Edit</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No projects found</td></tr>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>
