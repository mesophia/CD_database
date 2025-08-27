<!DOCTYPE html>
<html>
<head>
    <title>Structures</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        img {
            max-width: 200px;
        }
    </style>
</head>
<body>

<h2>Small Molecule Inhibitors</h2>

<table>
    <tr>
        <th>Inhibitor Name</th>
        <th>SMILES</th>
        <th>2D Structure</th>
    </tr>

<?php
$csvFile = fopen("Inhibitors_cleaned.csv", "r");
$header = fgetcsv($csvFile); // skip header

while (($row = fgetcsv($csvFile)) !== FALSE) {
    $name = $row[0];  // Assuming Inhibitor_Name is column 0
    $smiles = $row[1]; // Assuming SMILES is column 1

    // Sanitize filename (same way we did when generating images)
    $imageFile = str_replace([" ", "/", "(", ")", ":", "{" ,"}"], "_", $name) . ".png";
    $imagePath = "images/molecules_named/$imageFile";

    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$smiles</td>";
    echo "<td><img src='$imagePath' alt='Structure of $name'></td>";
    echo "</tr>";
}

fclose($csvFile);
?>

</table>
</body>
</html>
