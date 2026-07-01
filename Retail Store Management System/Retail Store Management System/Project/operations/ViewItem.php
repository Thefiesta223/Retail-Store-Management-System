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
    <title>View Details</title>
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

echo '<table>
<tr>
<th>Item Name</th>
<th>Price</th>
<th>Item ID</th>
<th>Expiry Date</th>
<th>Quantity</th>
<th>Supplier Name</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $Inventory_ID = $row['Inventory_ID'];
        $Names = $row['Names'];
        $Price = $row['Price'];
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
        </tr>';
    }
}
echo '</table>
    </div>
</body>
</html>';

mysqli_close($conn);
?>