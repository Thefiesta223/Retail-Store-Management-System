<?php
include 'conf.php';

if (isset($_GET['Customer_ID'])) {
    $Customer_ID = $_GET['Customer_ID'];

    $stmt = mysqli_prepare($conn, "DELETE FROM customer WHERE Customer_ID = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $Customer_ID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    header("Location: Delete_Customer.php");
    exit();
} else {
    echo "No Customer_ID specified.";
}

mysqli_close($conn);
?>