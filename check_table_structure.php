<?php
include 'config/db.php';

// Check if the estimates table exists and show its structure
$query = "DESCRIBE estimates";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<h3>Estimates table structure:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Check if invoice_created column exists specifically
$query = "SHOW COLUMNS FROM estimates LIKE 'invoice_created'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<p><strong>invoice_created column EXISTS</strong></p>";
} else {
    echo "<p><strong>invoice_created column DOES NOT EXIST</strong></p>";
}
?>
