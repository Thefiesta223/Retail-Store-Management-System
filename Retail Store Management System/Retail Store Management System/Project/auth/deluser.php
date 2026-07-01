<?php
include 'conf.php';

if (isset($_GET['Users_ID'])) {
    $Users_ID = $_GET['Users_ID'];

    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE Users_ID = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $Users_ID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    header("Location: delviewuser.php");
    exit();
} else {
    echo "No itemid specified.";
}

mysqli_close($conn);
?>