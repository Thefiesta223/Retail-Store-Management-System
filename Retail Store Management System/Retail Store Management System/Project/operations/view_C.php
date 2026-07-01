<?php
include 'conf.php';

$sql = "SELECT * FROM customer"; 
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Customer Details</title>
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
<th>Customer Name</th>
<th>Customer ID</th>
<th>Email</th>
<th>Phone</th>
<th>Date</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        
        $Customer_Name = $row['Customer_Name'];
        $Customer_ID = $row['Customer_ID'];
        $Email = $row['Email'];
        $Mobile_Number = $row['Mobile_Number'];
        $Join_Date = $row['Join_Date'];

        echo 
        '<tr>
        <td>'.$Customer_Name.'</td>
        <td>'.$Customer_ID.'</td>
        <td>'.$Email.'</td>
        <td>'.$Mobile_Number.'</td>
        <td>'.$Join_Date.'</td>
        </tr>';
    }
}

echo '</table>
</body>
</html>';

mysqli_close($conn);
?>
