<?php
include 'conf.php';

$sql = "SELECT * FROM schedule"; 
$result = mysqli_query($conn, $sql);

echo 
'<!DOCTYPE html>
<html>
<head>
    <title>Assign Delivery</title>
    <link rel="stylesheet" type="text/css" href="table.css">
</head>
<body>';

echo '<table border="1" cellpadding="2" cellspacing="2">
<tr>
<th>NIC</th>
<th>Schedule ID</th>
<th>Name</th>
<th>Location</th>
<th>Date</th>
<th>UPDATE</th>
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
        <td><a href="assupdate.php?Schedule_ID='.$Schedule_ID.'" onclick="return confirm(\'Are you sure you want to update this Assign Delivery?\');">UPDATE</a></td>
        </tr>';
    }
}
echo '</table>';

mysqli_close($conn);
?>