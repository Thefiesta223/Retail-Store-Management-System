<?php
include 'conf.php';

$sql = "SELECT * FROM users"; 
$result = mysqli_query($conn, $sql);

echo '<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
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
<th>User ID</th>
<th>Username</th>
<th>Password</th>
<th>User Type</th>
<th>UPDATE</th>
</tr>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $Users_ID = htmlspecialchars($row['Users_ID']);
        $Username = htmlspecialchars($row['Username']);
        $Password = htmlspecialchars($row['Password']);
        $UserType = htmlspecialchars($row['UserType']);

        echo '<tr>
        <td>'.$Users_ID.'</td>
        <td>'.$Username.'</td>
        <td>'.$Password.'</td>
        <td>'.$UserType.'</td>
        <td><a href="Update_User.php?Users_ID='.$Users_ID.'" onclick="return confirm(\'Are you sure you want to update this user?\');">UPDATE</a></td>
        </tr>';
    }
} else {
    echo '<tr><td colspan="5">No records found</td></tr>';
}

echo '</table></div>';

mysqli_close($conn);
?>
