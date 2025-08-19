<?php
include 'config/db.php';

// Add the missing invoice_created column to estimates table
$query = "ALTER TABLE estimates ADD COLUMN invoice_created BOOLEAN DEFAULT FALSE";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "Successfully added invoice_created column to estimates table";
} else {
    echo "Error adding column: " . mysqli_error($conn);
}

// Verify the column was added
$verify_query = "SHOW COLUMNS FROM estimates LIKE 'invoice_created'";
$verify_result = mysqli_query($conn, $verify_query);

if (mysqli_num_rows($verify_result) > 0) {
    echo "<br>Column verified: invoice_created exists in estimates table";
} else {
    echo "<br>Column verification failed";
}
?>
