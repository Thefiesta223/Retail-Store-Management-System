<?php 
include 'conf.php';


$Customer_Name = trim($_POST['Customer_Name']);
$Customer_ID = trim($_POST['Customer_ID']);
$Email = trim($_POST['Email']);
$Mobile_Number = trim($_POST['Mobile_Number']);  
$Join_Date = trim($_POST['Join_Date']);  


$sql = "UPDATE customer
        SET Customer_Name = '$Customer_Name', 
            Email = '$Email', 
            Mobile_Number = '$Mobile_Number', 
            Join_Date = '$Join_Date' 
        WHERE Customer_ID = '$Customer_ID'";


if (mysqli_query($conn, $sql)) {
    
        echo "<script>alert('Customer successfully updated!'); window.location.href='Update_Customer.html';</script>";
    
} else {
    echo "<script>
        alert('Error: " . mysqli_error($conn) . "');
        window.history.back();
    </script>";
}

mysqli_close($conn);
?>
