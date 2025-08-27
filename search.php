<?php
// DB connection
$conn = new mysqli("192.168.101.70", "webuser", "", "cd");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get search term
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Search Results for: <span class="text-primary"><?php echo htmlspecialchars($query); ?></span></h2>

    <?php
    if ($query != '') {
        $stmt = $conn->prepare("SELECT TargetName FROM cd_structures WHERE TargetName = ?");
        $stmt->bind_param("s", $query);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<table class="table table-hover table-bordered bg-white shadow-sm">';
            echo '<thead class="table-primary"><tr><th>Target Name</th><th>Action</th></tr></thead><tbody>';
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['TargetName']}</td>
                        <td><a href='viewdetails.php?target=" . urlencode($row['TargetName']) . "' class='btn btn-sm btn-primary'>View Details</a></td>
                      </tr>";
            }
            echo '</tbody></table>';
        } else {
            echo '<div class="alert alert-warning">No results found for your search.</div>';
        }
        $stmt->close();
    } else {
        echo '<div class="alert alert-danger">Please enter a search term.</div>';
    }
    $conn->close();
    ?>
</div>
</body>
</html>
