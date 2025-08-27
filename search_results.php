<?php
include 'db_connection.php';

$search = mysqli_real_escape_string($conn, $_POST['query']);

$sql = "SELECT * FROM targets_cleaned 
        WHERE cds_name LIKE '%$search%' 
        OR alternative_names LIKE '%$search%' 
        OR associated_diseases LIKE '%$search%' 
        OR uniprot_id LIKE '%$search%'";

$result = mysqli_query($conn, $sql);
?>

<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h2>Search Results for "<?php echo htmlspecialchars($search); ?>"</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'>
                <tr>
                    <th>CDS Name</th>
                    <th>Alternative Names</th>
                    <th>Associated Diseases</th>
                    <th>UniProt ID</th>
                    <th>PDB IDs</th>
                    <th>Details</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>".htmlspecialchars($row['cds_name'])."</td>
                <td>".htmlspecialchars($row['alternative_names'])."</td>
                <td>".htmlspecialchars($row['associated_diseases'])."</td>
                <td>".htmlspecialchars($row['uniprot_id'])."</td>
                <td>".htmlspecialchars($row['pdb_ids'])."</td>
                <td><a href='details.php?uniprot_id=".urlencode($row['uniprot_id'])."'>View Details</a></td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "No results found.";
    }
    mysqli_close($conn);
    ?>
</body>
</html>
