<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CD Database Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-image: url('bg3.jpg'); height: 100vh; background-size: cover; background-position: center; }
    .nav-item { text-align: center; }
  </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Cluster of Differentiation Database</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="structural1.php">Structural Information</a></li>
        <li class="nav-item"><a class="nav-link active" href="mAbs.php">mAbs</a></li>
        <li class="nav-item"><a class="nav-link active" href="SiRNA.php">SiRNA</a></li>
        <li class="nav-item"><a class="nav-link active" href="smallmolecules.php">Inhibitors</a></li>
        <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Form -->
<div class="container my-4">
  <h2 class="text-center">Welcome to <strong>Cluster of Differentiation Database </strong></h2>
  <form action="" method="POST" class="d-flex justify-content-center my-4">
    <input class="form-control w-50" name="search" type="search" placeholder="Enter CD name, UniProt ID, Disease...">
    <button class="btn btn-primary ms-2" type="submit">Search</button>
  </form>

<?php
if (isset($_POST['search'])) {
    $conn = mysqli_connect("192.168.101.70", "webuser", "", "cd");

    if (!$conn) {
        die("<div class='alert alert-danger'>Database connection failed: " . mysqli_connect_error() . "</div>");
    }

    $search = mysqli_real_escape_string($conn, $_POST['search']);

    $query = "
        SELECT 
            Targets_cleaned.TargetName, 
            Targets_cleaned.UniprotID, 
            Targets_cleaned.AlternativeNames, 
            Targets_cleaned.AssociatedDiseases, 
            StructuralInformation.pdb_id, 
            StructuralInformation.Resolution, 
            Inhibitors_cleaned.Inhibitor_Name, 
            Inhibitors_cleaned.Clinical_status, 
            Biologics_mAbs.Name AS Biologic_Name, 
            Biologics_mAbs.ClinicalStatus AS Biologic_Status
        FROM Targets_cleaned
        LEFT JOIN StructuralInformation 
            ON Targets_cleaned.TargetID = StructuralInformation.TargetID
        LEFT JOIN TargetInhibitorMap_cleaned 
            ON Targets_cleaned.TargetID = TargetInhibitorMap.TargetID
        LEFT JOIN Inhibitors_cleaned 
            ON TargetInhibitorMap.Inhibitor_ID = Inhibitors_cleaned.Inhibitor_ID
        LEFT JOIN Biologics_mAbs 
            ON Targets_cleaned.TargetID = Biologics_mAbs.TargetID
        WHERE Targets_cleaned.TargetName LIKE '%$search%'
           OR Targets_cleaned.UniprotID LIKE '%$search%'
           OR Targets_cleaned.AlternativeNames LIKE '%$search%'
           OR Targets_cleaned.AssociatedDiseases LIKE '%$search%'
        ORDER BY Targets_cleaned.TargetName ASC
    ";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table class='table table-bordered table-striped'>
                <thead class='table-dark'>
                    <tr>
                        <th>CD Name</th>
                        <th>UniProt ID</th>
                        <th>Alternative Names</th>
                        <th>Diseases</th>
                        <th>PDB ID</th>
                        <th>Resolution</th>
                        <th>Inhibitor</th>
                        <th>Inhibitor Status</th>
                        <th>Biologic</th>
                        <th>Biologic Status</th>
                    </tr>
                </thead>
                <tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".htmlspecialchars($row['TargetName'])."</td>
                    <td>".htmlspecialchars($row['UniprotID'])."</td>
                    <td>".htmlspecialchars($row['AlternativeNames'])."</td>
                    <td>".htmlspecialchars($row['AssociatedDiseases'])."</td>
                    <td>".htmlspecialchars($row['pdb_id'])."</td>
                    <td>".htmlspecialchars($row['Resolution'])."</td>
                    <td>".htmlspecialchars($row['Inhibitor_Name'])."</td>
                    <td>".htmlspecialchars($row['Clinical_status'])."</td>
                    <td>".htmlspecialchars($row['Biologic_Name'])."</td>
                    <td>".htmlspecialchars($row['Biologic_Status'])."</td>
                  </tr>";
        }
        
        echo "</tbody></table>";
    } else {
        echo "<div class='alert alert-warning'>No records found.</div>";
    }

    mysqli_close($conn);
}
?>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
