<?php
$connection = mysqli_connect("192.168.101.70", "root", "", "cd");

if (isset($_POST['search'])) {
    $id = mysqli_real_escape_string($connection, $_POST['get_id']);
    $query = "SELECT `CD_Name`, `NCT_No.`, `Study_title`, `Route_of_administration`, `Company`, `Place`, `ClinicalStatus` 
              FROM biologics_mabs 
              WHERE `CD_Name` = '$id'";
    $query_run = mysqli_query($connection, $query);
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cluster of Differentiation Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-item { text-align: center; }
        body { background-image: url('bg3.jpg'); height: 100vh; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Cluster of Differentiation Database</a>
    </div>
</nav>

<div class="container"><br>
    <h1 align="center">WELCOME TO THE <strong>Cluster of Differentiation Database</strong></h1><br>

    <form class="d-md-flex" action="" method="POST">
        <input class="form-control me-2" name="get_id" type="search" placeholder="Enter the CD name" aria-label="Search">
        <button class="btn btn-outline-success" name="search" type="submit">Search</button>
    </form>
    <br><br>

    <?php if (isset($query_run)): ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th scope="col">CD Name</th>
                    <th scope="col">NCT No.</th>
                    <th scope="col">Title of the Study</th>
                    <th scope="col">Route of Administration</th>
                    <th scope="col">Company/Sponsor</th>
                    <th scope="col">Place</th>
                    <th scope="col">Clinical Status</th>
                </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($query_run) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query_run)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['CD_Name']); ?></td>
                            <?php $nct = htmlspecialchars($row['NCT_No.']); ?>
                            <td><?php echo "<a href='https://clinicaltrials.gov/ct2/show/$nct' target='_blank'>$nct</a>"; ?></td>
                            <td><?php echo htmlspecialchars($row['Study_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['Route_of_administration']); ?></td>
                            <td><?php echo htmlspecialchars($row['Company']); ?></td>
                            <td><?php echo htmlspecialchars($row['Place']); ?></td>
                            <td><?php echo htmlspecialchars($row['ClinicalStatus']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No Record Found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
