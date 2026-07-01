<?php
include 'conf.php';

$sql = "SELECT * FROM users"; 
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>View User Details</title>
    <link rel="stylesheet" type="text/css" href="table.css">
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
<th>User ID</th>
<th>Username</th>
<th>Password</th>
<th>User Type</th>
<th>DELETE</th>

</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        
        $Users_ID = $row['Users_ID'];
        $Password = $row['Password'];
        $Username = $row['Username'];
        $UserType = $row['UserType'];

        echo 
        '<tr>
        <td>'.$Users_ID.'</td>
        <td>'.$Username.'</td>
        <td>'.$Password.'</td>
        <td>'.$UserType.'</td>
         <td><a href="deluser``.php?Users_ID='.$Users_ID.'" onclick="return confirm(\'Are you sure you want to delete this item?\');">DELETE</a></td>
        </tr>';
    }
}
echo '</table>';

mysqli_close($conn);
?>