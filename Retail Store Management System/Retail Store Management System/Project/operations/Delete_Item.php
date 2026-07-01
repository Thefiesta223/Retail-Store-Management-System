<?php
include 'conf.php';

if (isset($_GET['Inventory_ID'])) {
    $Inventory_ID = $_GET['Inventory_ID'];

    $stmt = mysqli_prepare($conn, "DELETE FROM inventory WHERE Inventory_ID = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $Inventory_ID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    header("Location: Delitem.php");
    exit();
} else {
    echo "No itemid specified.";
}

mysqli_close($conn);
?>