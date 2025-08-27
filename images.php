<?php
// Connect to MySQL
$mysqli = new mysqli("192.168.101.70", "root", "", "cd"; // Replace "your_database" with your DB name

// Open the CSV file
$csvFile = fopen("Inhibitors_cleaned.csv", "r");
if (!$csvFile) {
    die("❌ CSV file not found!");
}

// Read the header row
$header = fgetcsv($csvFile);
$inhibitorIndex = array_search("Inhibitor_Name", $header);
$imageFileIndex = array_search("Image_File", $header);

// Check required columns
if ($inhibitorIndex === false || $imageFileIndex === false) {
    die("❌ CSV must contain 'Inhibitor_Name' and 'Image_File' columns.");
}

// Process each row
while (($row = fgetcsv($csvFile)) !== FALSE) {
    $inhibitorName = trim($row[$inhibitorIndex]);
    $imageFile = trim($row[$imageFileIndex]);

    // Skip if empty
    if ($inhibitorName === '' || $imageFile === '') continue;

    $imagePath = "molecule_images/" . $imageFile;

    // Prepare and execute update
    $stmt = $mysqli->prepare("UPDATE inhibitors SET image_path = ? WHERE Inhibitor_Name = ?");
    $stmt->bind_param("ss", $imagePath, $inhibitorName);
    if ($stmt->execute()) {
        echo "✅ Updated $inhibitorName → $imagePath<br>";
    } else {
        echo "❌ Failed to update $inhibitorName<br>";
    }
}

fclose($csvFile);
$mysqli->close();
echo "<br>✅ All updates completed.";
?>
