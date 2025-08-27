<?php
$csvFile = "Biologics_PROTACs.csv";
$searchQuery = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
$targetQuery = isset($_GET['target']) ? trim($_GET['target']) : '';
?>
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

  <div class="container">
    <div class="info-container">
      <h2 class="text-center mb-3">PROTACs Target Details</h2>

      <!-- Search (only shown when not viewing single target) -->
      <?php if ($targetQuery === ''): ?>
        <form method="GET" class="d-flex justify-content-center mb-4">
          <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search by Target Name..." value="<?php echo htmlspecialchars(isset($_GET['search'])?$_GET['search']:''); ?>">
          <button class="btn btn-primary" type="submit">Search</button>
        </form>
      <?php endif; ?>

      <?php
      if (!file_exists($csvFile)) {
        echo "<div class='alert alert-danger text-center'>Unable to read <strong>$csvFile</strong>.</div>";
      } else {
        $file = fopen($csvFile, "r");
        $headers = fgetcsv($file);
        if ($headers === false) {
          echo "<div class='alert alert-warning text-center'>CSV appears empty or invalid.</div>";
          fclose($file);
        } else {
          $targetIndex = array_search("TargetName", array_map('trim', $headers));
          if ($targetIndex === false) {
            echo "<div class='alert alert-danger text-center'>CSV does not contain a <strong>TargetName</strong> column.</div>";
            fclose($file);
          } else {
            if ($targetQuery !== '') {
              // show single target details
              $found = false;
              while (($row = fgetcsv($file)) !== false) {
                if (strcasecmp(trim($row[$targetIndex]), $targetQuery) === 0) {
                  echo "<div class='table-responsive'>";
                  echo "<table class='table table-bordered'>";
                  foreach ($headers as $i => $header) {
                    echo "<tr><th style='width:30%;'>" . htmlspecialchars(trim($header)) . "</th>";
                    echo "<td>" . htmlspecialchars($row[$i]) . "</td></tr>";
                  }
                  echo "</table></div>";
                  $found = true;
                  break;
                }
              }
              if (!$found) {
                echo "<div class='alert alert-info text-center'>No information found for <strong>" . htmlspecialchars($targetQuery) . "</strong>.</div>";
              } else {
                // optional back button
                echo "<div class='text-center mt-3'><a class='btn btn-outline-secondary' href='PROTACs.php'>Back to list</a></div>";
              }
              fclose($file);
            } else {
              // list / search mode
              echo "<div class='table-responsive'>";
              echo "<table class='table table-bordered table-hover text-center align-middle'>";
              echo "<thead class='table-dark'><tr><th>Target Name</th><th>Action</th></tr></thead><tbody>";
              while (($row = fgetcsv($file)) !== false) {
                $targetName = trim($row[$targetIndex]);
                if ($searchQuery === '' || strpos(strtolower($targetName), $searchQuery) !== false) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($targetName) . "</td>";
                  echo "<td><a class='btn btn-info btn-sm' href='PROTACs.php?target=" . urlencode($targetName) . "'>View Details</a></td>";
                  echo "</tr>";
                }
              }
              echo "</tbody></table></div>";
              fclose($file);
            }
          }
        }
      }
      ?>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
