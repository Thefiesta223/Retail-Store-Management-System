<?php 
include 'conf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nic = trim($_POST['NIC']);
    $scheduleid = trim($_POST['Schedule_ID']);
    $name = trim($_POST['Name']);
    $address = trim($_POST['Address']);  
    $date = trim($_POST['Dates']); 

    $sql = "INSERT INTO schedule (NIC, Schedule_ID, Name, Address, Dates)
    VALUES ('$nic', '$scheduleid', '$name', '$address', '$date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Assign Delivery successfully Added!');
            window.location.href='AddDelivery.php'; // Redirect or change as needed
        </script>";
    } else {
        echo "<script>
            alert('Error: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }

    mysqli_close($conn);
}
?>

