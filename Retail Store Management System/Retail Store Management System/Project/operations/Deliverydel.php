<?php
include 'conf.php';

$sql = "SELECT * FROM schedule"; 
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Assign Delivery</title>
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
<th>NIC</th>
<th>Schedule ID</th>
<th>Name</th>
<th>Location</th>
<th>Date</th>
<th>DELETE</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $NIC = $row['NIC'];
        $Schedule_ID = $row['Schedule_ID'];
        $Name = $row['Name']; 
        $Address = $row['Address'];
        $Dates = $row['Dates'];

        echo 
        '<tr>
        <td>'.$NIC.'</td>
        <td>'.$Schedule_ID.'</td>
        <td>'.$Name.'</td>
        <td>'.$Address.'</td>
        <td>'.$Dates.'</td>
        <td><a href="Deliverydelconf.php?scheduleid='.$Schedule_ID.'" onclick="return confirm(\'Are you sure you want to delete this AssignDelivery?\');">DELETE</a></td>
        </tr>';
    }
}
echo '</table>';

mysqli_close($conn);
?>