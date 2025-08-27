<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM inhibitors_cleaned WHERE Inhibitor_ID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Small Molecule Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: #333;
            padding: 10px 20px;
        }
        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        footer {
            background-color: #333;
            color: white;
            padding: 10px;
            text-align: center;
            margin-top: 30px;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .smiles-box {
            font-family: monospace;
            background: #f9f9f9;
            border: 1px solid #ccc;
            padding: 10px;
            margin: 20px auto;
            width: fit-content;
        }
        .molecule-image {
            display: block;
            margin: 20px auto;
            max-width: 500px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Cluster of Differentiation Database</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="smallmolecules.php">Small Molecules Inhibitors</a></li>
        <li class="nav-item"><a class="nav-link" href="biologics.php">Biologics</a></li>
        <li class="nav-item"><a class="nav-link" href="protacs.php">PROTACs</a></li>
        <li class="nav-item"><a class="nav-link" href="sirna.php">SiRNA</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!empty($row['SMILES'])): ?>
    <div class="smiles-box">
        <strong>SMILES:</strong> <?php echo htmlspecialchars($row['SMILES']); ?>
    </div>
<?php endif; ?>

<?php
// Fetch molecule image from NIH CACTUS
if (!empty($row['SMILES'])) {
    $smiles_encoded = urlencode($row['SMILES']);
    $image_url = "https://cactus.nci.nih.gov/chemical/structure/" . $smiles_encoded . "/image?format=png&width=500&height=500";
    echo "<img class='molecule-image' src='{$image_url}' alt='Molecule Structure'>";
}
?>

<table>
    <tbody>
    <?php
    // Fields for the table (SMILES removed)
    $fields = [
        'Inhibitor ID' => 'Inhibitor_ID',
        'Target Name' => 'TargetName',
        'Inhibitor Name' => 'Inhibitor_Name',
        'Clinical Status' => 'Clinical_Status',
        'Core Moiety' => 'Core_Moeity',
        'Type of Molecule' => 'Type_of_Molecule',
        'Molecular Weight' => 'Molecular_Weight',
        'XLogP3' => 'XLogP3',
        'TPSA' => 'TPSA',
        'HBD Count' => 'HBD_Count',
        'HBA Count' => 'HBA_Count',
        'Rotatable Bond Count' => 'Rotatable_Bond_Count'
    ];

    foreach ($fields as $label => $column) {
        if (!empty($row[$column])) {
            echo "<tr>
                    <th>{$label}</th>
                    <td>" . htmlspecialchars($row[$column]) . "</td>
                  </tr>";
        }
    }
    ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
</body>
</html>
