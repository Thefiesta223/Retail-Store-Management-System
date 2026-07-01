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
<th>Join Date</th>
<th>Action</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>
            <td>' . htmlspecialchars($row['Customer_Name']) . '</td>
            <td>' . htmlspecialchars($row['Customer_ID']) . '</td>
            <td>' . htmlspecialchars($row['Email']) . '</td>
            <td>' . htmlspecialchars($row['Mobile_Number']) . '</td>
            <td>' . htmlspecialchars($row['Join_Date']) . '</td>
            <td><a href="DeleteCus.php?Customer_ID=' . urlencode($row['Customer_ID']) . '">DELETE</a></td>

        </tr>';
    }
} else {
    echo '<tr><td colspan="6">No customers found.</td></tr>';
}

echo '</table>
</body>
</html>';

mysqli_close($conn);
?>

