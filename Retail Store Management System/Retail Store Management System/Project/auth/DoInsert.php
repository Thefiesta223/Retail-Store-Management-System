<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'conf.php';


$Username = trim($_POST['Username']);
$NIC = trim($_POST['NIC']);
$Phone_Number = trim($_POST['Phone_Number']);
$Email = trim($_POST['Email']);  
$UserType = trim($_POST['User_Type']); 
$Password = $_POST['Password'];
$Users_ID = $_POST['Users_ID'];



$sql_users = "INSERT INTO users (Users_ID, UserType, Password, Username)
VALUES ('$Users_ID', '$UserType', '$Password', '$Username')";

if (mysqli_query($conn, $sql_users)) {
    
    switch (strtolower($UserType)) {
       case 'manager':
        $sql_role = "INSERT INTO manager (Users_ID, Email, NIC, Phone_Number)
                     VALUES ('$Users_ID', '$Email', '$NIC', '$Phone_Number')";
        break;
    case 'owner':
        $sql_role = "INSERT INTO owners (Users_ID, Email, NIC, Phone_Number)
                     VALUES ('$Users_ID', '$Email', '$NIC', '$Phone_Number')";
        break;
    case 'cashier':
        $sql_role = "INSERT INTO cashier (Users_ID, Email, NIC, Phone_Number)
                     VALUES ('$Users_ID', '$Email', '$NIC', '$Phone_Number')";
        break;
    case 'staff':
        $sql_role = "INSERT INTO staff (Users_ID, Email, NIC, Phone_Number)
                     VALUES ('$Users_ID', '$Email', '$NIC', '$Phone_Number')";
        break;
    case 'driver':
        $sql_role = "INSERT INTO driver (Users_ID, Email, NIC, Phone_Number)
                     VALUES ('$Users_ID', '$Email', '$NIC', '$Phone_Number')";
            break;
        default:
            echo "<script>alert('Invalid User Type selected.'); window.history.back();</script>";
            exit();
    }

  
    if (mysqli_query($conn, $sql_role)) {
        echo "<script>
            alert('Registration successful!');
            window.location.href = 'owner_Register.html';
        </script>";
    } else {
        echo "<script>
            alert('Error inserting into $UserType table: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }

} else {
    echo "<script>
        alert('Error inserting into users table: " . mysqli_error($conn) . "');
        window.history.back();
    </script>";
}
mysqli_close($conn);
?>
