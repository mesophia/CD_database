<?php
include 'db_connection.php';

$table  = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';
$target = isset($_GET['target']) ? mysqli_real_escape_string($conn, $_GET['target']) : '';

if (!$table || !$target) {
    die("Invalid request.");
}

// Whitelist table names to avoid SQL injection
$allowedTables = [
    'inhibitors_cleaned',
    'biologics_mabs',
    'biologics_sirnas',
    'cd_structures',
    'biologics_protacs'
];

if (!in_array($table, $allowedTables)) {
    die("Invalid table.");
}

// Fetch all rows for this TargetName
$sql = "SELECT * FROM `$table` WHERE TargetName = '$target'";
$result = mysqli_query($conn, $sql);

echo "<!DOCTYPE html><html><head><title>Details - " . htmlspecialchars($target) . "</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body class='p-4'>";
echo "<a href='javascript:history.back()' class='btn btn-secondary mb-4'>&larr; Back</a>";
echo "<h2>Details for: <span class='text-primary'>" . htmlspecialchars($target) . "</span></h2>";

if ($result && mysqli_num_rows($result) > 0) {
    echo "<div class='table-responsive'><table class='table table-bordered table-striped'>";
    echo "<thead><tr>";

    // Table headers
    $fields = mysqli_fetch_fields($result);
    foreach ($fields as $field) {
        echo "<th>" . htmlspecialchars($field->name) . "</th>";
    }
    echo "</tr></thead><tbody>";

    // Table rows
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }

    echo "</tbody></table></div>";
} else {
    echo "<p class='text-danger'>No details found for this target.</p>";
}

echo "</body></html>";

mysqli_close($conn);
?>
