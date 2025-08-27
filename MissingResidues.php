<!-- structural.php -->
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ccc;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Missing Residues</h2>
    <table>
        <thead>
            <tr>
                <?php
                $file = fopen("MissingResidues.csv", "r");
                if ($file) {
                    $headers = fgetcsv($file);
                    foreach ($headers as $header) {
                        echo "<th>" . htmlspecialchars($header) . "</th>";
                    }
                    echo "</tr></thead><tbody>";

                    while (($row = fgetcsv($file)) !== false) {
                        echo "<tr>";
                        foreach ($row as $cell) {
                            echo "<td>" . htmlspecialchars($cell) . "</td>";
                        }
                        echo "</tr>";
                    }

                    fclose($file);
                } else {
                    echo "<tr><td colspan='100%'>Unable to read file.</td></tr>";
                }
                ?>
            </tbody>
    </table>
</body>
</html>
