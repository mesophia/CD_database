<?php
$connection = mysqli_connect("192.168.101.70", "webuser", "", "cd");
if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Handle search query
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($connection, $_GET['search']);
    $query = "SELECT Inhibitor_ID, TargetName FROM inhibitors_cleaned 
              WHERE TargetName LIKE '%$search%' 
              OR Inhibitor_ID LIKE '%$search%'";
} else {
    $query = "SELECT Inhibitor_ID, TargetName FROM inhibitors_cleaned";
}

$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Small Molecules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Header Banner Styles */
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

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Small Molecule Inhibitors</h2>

    <!-- Search Form -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by ID or Target Name" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <!-- Table -->
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Target Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['Inhibitor_ID']); ?></td>
                    <td><?php echo htmlspecialchars($row['TargetName']); ?></td>
                    <td>
                        <a href="small_molecule_details.php?id=<?php echo urlencode($row['Inhibitor_ID']); ?>" class="btn btn-primary btn-sm">
                            View Details
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="3" class="text-center">No records found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
