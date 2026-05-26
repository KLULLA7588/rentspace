<?php
// Turn off error reporting for mysqli to use custom logic
mysqli_report(MYSQLI_REPORT_OFF);

// Try connecting without the explicit port first
$conn = @mysqli_connect(
    "sql100.infinityfree.com",
    "if0_41046490",
    "khushilulla7588",
    "if0_41046490_group_db"
);

if (!$conn) {
    // This will help you see the exact error if it fails again
    die("Database connection failed: " . mysqli_connect_error());
}
?>