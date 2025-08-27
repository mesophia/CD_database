<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PROTACs Info</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* same gradient banner as index.php */
    .header-banner {
      background: linear-gradient(to right, #a64b00, #000066, #660000);
      color: white;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .header-banner img { height: 55px; }
    .header-text { text-align: center; flex: 1; margin: 0 20px; }
    .header-text h1 { font-size: 20px; margin: 0; font-weight: 700; }
    .header-text p { font-size: 14px; margin: 0; }

    /* page content */
    body { background-color: #f8f9fb; }
    .info-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      margin-top: 30px;
    }
    footer { margin-top: 40px; }
  </style>
</head>
<body>

  <!-- Gradient Banner (same as index.php) -->
  <div class="header-banner">
    <img src="images/Emblem_of_India.svg" alt="Emblem of India">
    <div class="header-text">
      <h1>Department of Pharmacoinformatics</h1>
    <p>National Institute of Pharmaceuticals Education and Research, Mohali, S.A.S. Nagar, Punjab</p>
    </div>
    <img src="images/niper-logo.svg" alt="NIPER Logo">
  </div>
<?php include 'navbar.php'; ?>
<div class="info-container">
    <h2 class="text-center mb-4">mAb Target Details</h2>

    <?php
    if (isset($_GET['target'])) {
        $targetQuery = trim($_GET['target']);
        $file = fopen("Biologics_mAbs.csv", "r");

        if ($file) {
            $headers = fgetcsv($file);
            $targetIndex = array_search("TargetName", array_map('trim', $headers));
            $found = false;

            while (($row = fgetcsv($file)) !== false) {
                if (strcasecmp(trim($row[$targetIndex]), $targetQuery) === 0) {
                    echo "<div class='row g-4'>";
                    foreach ($headers as $i => $header) {
                        echo "<div class='col-md-6'>";
                        echo "<div class='card shadow-sm h-100'>";
                        echo "<div class='card-body'>";
                        echo "<h6 class='card-title text-primary'>" . htmlspecialchars(trim($header)) . "</h6>";
                        echo "<p class='card-text'>" . htmlspecialchars($row[$i]) . "</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                    }
                    echo "</div>";
                    $found = true;
                    break;
                }
            }

            fclose($file);

            if (!$found) {
                echo "<p class='text-center text-danger'>No information found for the selected target.</p>";
            }
        } else {
            echo "<p class='text-center text-danger'>Unable to read Biologics_mAbs.csv.</p>";
        }
    } else {
        echo "<p class='text-center'>No target selected.</p>";
    }
    ?>
</div>
</body>
</html>
