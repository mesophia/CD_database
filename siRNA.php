<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiRNA Target Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Header Banner Styles (same as index.php) */
        .header-banner {
            background: linear-gradient(to right, #a64b00, #000066, #660000);
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-banner img {
            height: 55px;
        }
        .header-text {
            text-align: center;
            flex: 1;
            margin: 0 20px;
        }
        .header-text h1 {
            font-size: 20px;
            margin: 0;
            font-weight: bold;
        }
        .header-text p {
            font-size: 14px;
            margin: 0;
        }

        /* Content styles */
        body { background-color: #f0f2f5; }
        .info-container {
            background: white;
            padding: 30px;
            max-width: 800px;
            margin: 40px auto 80px auto;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgb(149 157 165 / 0.2);
        }
        th {
            background-color: black !important;
            color: white !important;
        }
        td { background-color: #f8f9fa; }
        footer {
            background-color: #343a40;
            color: #ddd;
            padding: 15px 0;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Gradient Banner with Logos -->
<div class="header-banner">
    <img src="images/Emblem_of_India.svg" alt="Emblem of India">
    <div class="header-text">
        <h1>Department of Pharmacoinformatics</h1>
        <p>National Institute of Pharmaceuticals Education and Research, Mohali, S.A.S. Nagar, Punjab</p>
    </div>
    <img src="images/niper-logo.svg" alt="NIPER Logo">
</div>

<!-- Navbar -->
<?php include 'navbar.php'; ?>

<!-- Content -->
<div class="info-container">
    <h2 class="text-center mb-4">Silencing-RNA (SiRNA) Target Details</h2>

    <!-- Search Bar -->
    <form class="mb-4" method="get" action="siRNA_info.php">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search target..." 
                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button class="btn btn-secondary" type="submit">Search</button>
        </div>
    </form>

    <?php
    $csvFile = "Biologics_siRNAs.csv";

    if (!file_exists($csvFile)) {
        echo "<p class='text-center text-danger'>Unable to read $csvFile.</p>";
        exit;
    }

    $file = fopen($csvFile, "r");
    $headers = fgetcsv($file); // Get column headers
    $targetIndex = array_search("TargetName", array_map('trim', $headers));

    if (isset($_GET['target']) && $_GET['target'] !== '') {
        // Show details for one target
        $targetQuery = trim($_GET['target']);
        $found = false;

        while (($row = fgetcsv($file)) !== false) {
            if (strcasecmp(trim($row[$targetIndex]), $targetQuery) === 0) {
                echo "<table class='table table-bordered'>";
                foreach ($headers as $i => $header) {
                    echo "<tr>";
                    echo "<th>" . htmlspecialchars(trim($header)) . "</th>";
                    echo "<td>" . htmlspecialchars($row[$i]) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                $found = true;
                break;
            }
        }

        if (!$found) {
            echo "<p class='text-center text-danger'>No information found for the selected target.</p>";
        }
    } else {
        // Show only Target Name + View Details button (with search filter if provided)
        $searchTerm = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
        echo "<table class='table table-bordered table-hover'>";
        echo "<tr><th>Target Name</th><th>Action</th></tr>";

        while (($row = fgetcsv($file)) !== false) {
            $targetName = trim($row[$targetIndex]);
            if ($searchTerm === '' || strpos(strtolower($targetName), $searchTerm) !== false) {
                $safeName = htmlspecialchars($targetName);
                echo "<tr>";
                echo "<td>$safeName</td>";
                echo "<td><a class='btn btn-primary btn-sm' href='siRNA_info.php?target=" . urlencode($targetName) . "'>View Details</a></td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    }

    fclose($file);
    ?>
</div>

<!-- Footer -->
<footer>
    &copy; <?php echo date("Y"); ?> CD Protein Database. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
