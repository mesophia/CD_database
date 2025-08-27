<?php
// Connect to database

$conn = new mysqli("192.168.101.70", "webuser", "", "cd");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get CD target from URL
if (!isset($_GET['target'])) {
    die("Error: CD name not provided.");
}
$cdTarget = $_GET['target'];

// Query the inhibitors specific to selected CD
$sql = "SELECT * FROM inhibitors_cleaned WHERE TargetName = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $cdTarget);
$stmt->execute();
$result = $stmt->get_result();

// Check for results
if ($result->num_rows === 0) {
    echo "<div class='container mt-5'><h4>No inhibitors found for <strong>$cdTarget</strong>.</h4></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Small Molecule Inhibitors for <?php echo htmlspecialchars($cdTarget); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            padding: 20px;
        }
        .inhibitor-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .structure-img {
            max-height: 150px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Small Molecule Inhibitors <strong><?php echo htmlspecialchars($cdTarget); ?></strong></h2>

        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="inhibitor-card row">
                <div class="col-md-4 text-center">
                    <?php
                        $inhibitorName = $row['Inhibitor_Name'];
                        $imagePath = "molecule_images/" . str_replace("-", "_", $inhibitorName) . ".jpg";
                        $fullImagePath = $_SERVER['DOCUMENT_ROOT'] . "/" . $imagePath;

                        if (file_exists($fullImagePath)) {
                            echo "<img src='/$imagePath' class='structure-img' alt='Structure of $inhibitorName'>";
                        } else {
                            echo "<p><em>Structure image not available for:</em> <strong>$inhibitorName</strong></p>";
                        }
                    ?>
                </div>
                <div class="col-md-8">
                    <table class="table table-sm table-bordered">
                        <tbody>
                        <?php
                            foreach ($row as $key => $value) {
                                if ($key === 'Image_File') continue;
                                echo "<tr><th>$key</th><td>" . htmlspecialchars($value) . "</td></tr>";
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
