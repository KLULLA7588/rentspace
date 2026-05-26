<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(
        "sql100.infinityfree.com",
        "if0_41046490",
        "NEW_PASSWORD_HERE",
        "if0_41046490_group_db",
        3306
    );
    echo "DB CONNECTED 🎉";
} catch (Throwable $e) {
    echo $e->getMessage();
}
