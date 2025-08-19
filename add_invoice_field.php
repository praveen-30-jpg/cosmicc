<?php
// Script to add invoice_created field to estimates table
include 'config/db.php';

try {
    // Check if the column already exists
    $check_query = "SHOW COLUMNS FROM estimates LIKE 'invoice_created'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) == 0) {
        // Add the invoice_created column
        $alter_query = "ALTER TABLE estimates ADD COLUMN invoice_created BOOLEAN DEFAULT FALSE AFTER status";
        
        if (mysqli_query($conn, $alter_query)) {
            echo "Successfully added invoice_created field to estimates table.\n";
        } else {
            throw new Exception("Error adding column: " . mysqli_error($conn));
        }
    } else {
        echo "invoice_created field already exists in estimates table.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

mysqli_close($conn);
?>
