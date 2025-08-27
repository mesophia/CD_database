<!doctype html>
<?php


$conn = mysqli_connect("192.168.101.70", "webuser", "", "cd");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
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
    <h2 class="text-center mb-4">Monoclonal Antibodies</h2>


<div class="container mt-5">

  <!-- ✅ Search Bar -->
  <form method="GET" class="d-flex justify-content-center mb-4">
    <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search by Target Name..." value="<?php echo htmlspecialchars($searchQuery); ?>">
    <button class="btn btn-primary" type="submit">Search</button>
  </form>
<div class="table-container">
    <h2>Monoclonal Antibodies</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Target Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $file = fopen("Biologics_mAbs.csv", "r");
                if ($file) {
                    $headers = fgetcsv($file);
                    $targetIndex = array_search("TargetName", array_map('trim', $headers));

                    if ($targetIndex === false) {
                        echo "<tr><td colspan='2'>Error: 'TargetName' column not found.</td></tr>";
                    } else {
                        while (($row = fgetcsv($file)) !== false) {
                            $targetName = trim($row[$targetIndex]);
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($targetName) . "</td>";
                            echo "<td>
                                    <form action='mAb_info.php' method='GET' style='display:inline;'>
                                        <input type='hidden' name='target' value='" . htmlspecialchars($targetName, ENT_QUOTES) . "'>
                                        <button type='submit' class='btn btn-primary btn-sm'>View Details</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    }
                    fclose($file);
                } else {
                    echo "<tr><td colspan='2'>Error: Unable to open StructuralInformation.csv</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
