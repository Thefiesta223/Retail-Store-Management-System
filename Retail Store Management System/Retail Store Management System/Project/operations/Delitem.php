<?php
include 'conf.php';

$sql = "SELECT * FROM inventory"; 
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Item Details</title>
    <link rel="stylesheet" href="table.css">
</head>
<body>
 <header>
        <div class="logo">
            <img src="image.png" alt="Wickramasinghe Enterprises Logo">
        </div>
        <nav>
            <ul>
                <li><a href="Homepage.html">Home</a></li>
                <li><a href="Contactus.html">Contact Us</a></li>
                <li><a href="Location.html">Location</a></li>
                <li><a href="login.html">Login</a></li>
            </ul>
        </nav>
    </header>
    <div class="container">
';

echo '<table border="1" cellpadding="2" cellspacing="2">
<tr>
<th>Item Name</th>
<th>Price</th>
<th>Item ID</th>
<th>Expiry Date</th>
<th>Quantity</th>
<th>Supplier Name</th>
<th>DELETE</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $Names = $row['Names'];
        $Price = $row['Price'];
        $Inventory_ID = $row['Inventory_ID']; 
        $Expiry_Dates = $row['Expiry_Dates'];
        $Item_Quantity = $row['Item_Quantity'];
        $Supplier_Name = $row['Supplier_Name'];

        echo 
        '<tr>
        <td>'.$Names.'</td>
        <td>'.$Price.'</td>
        <td>'.$Inventory_ID.'</td>
        <td>'.$Expiry_Dates.'</td>
        <td>'.$Item_Quantity.'</td>
        <td>'.$Supplier_Name.'</td>
        <td><a href="Delete_Item.php?Inventory_ID='.$Inventory_ID.'" onclick="return confirm(\'Are you sure you want to delete this item?\');">DELETE</a></td>
        </tr>';
    }
}
echo '</table></div>';

mysqli_close($conn);
?>
