<?php
include 'conf.php';

if (isset($_GET['scheduleid'])) {
    $Schedule_ID = $_GET['scheduleid'];

    $stmt = mysqli_prepare($conn, "DELETE FROM schedule  WHERE Schedule_ID = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $Schedule_ID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
   
    header("Location: Deliverydel.php");
    exit();
} else {
    echo "No scheduleid specified.";
}

mysqli_close($conn);
?>