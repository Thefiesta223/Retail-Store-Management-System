<?php 
include 'conf.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $Inventory_ID = mysqli_real_escape_string($conn, trim($_POST['Inventory_ID']));
    $Names = mysqli_real_escape_string($conn, trim($_POST['Names']));
    $Price = floatval($_POST['Price']);
    $Expiry_Dates = mysqli_real_escape_string($conn, trim($_POST['Expiry_Dates']));
    $Item_Quantity = intval($_POST['Item_Quantity']);
    $Supplier_Name = mysqli_real_escape_string($conn, trim($_POST['Supplier_Name']));

    $sql = "INSERT INTO inventory (Inventory_ID, Names, Price, Expiry_Dates, Item_Quantity, Supplier_Name)
            VALUES ('$Inventory_ID', '$Names', $Price, '$Expiry_Dates', $Item_Quantity, '$Supplier_Name')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Item successfully Added!');
            window.location.href = 'Staff.html';
        </script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
} else {
    echo "Invalid request method.";
}

mysqli_close($conn);
?>