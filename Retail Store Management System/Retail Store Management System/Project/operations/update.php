<?php 
include 'conf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Inventory_ID    = trim($_POST['Inventory_ID']);
    $Names           = trim($_POST['Names']);
    $Price           = trim($_POST['Price']);
    $Expiry_Dates    = trim($_POST['Expiry_Dates']);
    $Item_Quantity   = trim($_POST['Item_Quantity']);
    $Supplier_Name   = trim($_POST['Supplier_Name']);

   $sql = "UPDATE inventory
        SET Names = '$Names', 
            Price = '$Price', 
            Expiry_Dates = '$Expiry_Dates', 
            Item_Quantity = '$Item_Quantity', 
            Supplier_Name = '$Supplier_Name'
        WHERE Inventory_ID = '$Inventory_ID'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Item successfully updated!');
            window.location.href = 'viewupdate.php';
        </script>";
    } else {
        echo "<script>
            alert('Error: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }

    mysqli_close($conn);
} else {
    echo "<script>
        alert('Invalid request method.');
        window.history.back();
    </script>";
}
?>
