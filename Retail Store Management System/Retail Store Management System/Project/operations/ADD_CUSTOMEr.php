<?php 
include 'conf.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    if (
        isset($_POST['Customer_Name']) && isset($_POST['Customer_ID']) &&
        isset($_POST['Email']) && isset($_POST['Mobile_Number']) &&
        isset($_POST['Join_Date'])
    ) {
        $Customer_Name = trim($_POST['Customer_Name']);
        $Customer_ID = trim($_POST['Customer_ID']);
        $Email = trim($_POST['Email']);
        $Mobile_Number = trim($_POST['Mobile_Number']);  
        $Join_Date = trim($_POST['Join_Date']);  

        
        $Customer_Name = mysqli_real_escape_string($conn, $Customer_Name);
        $Customer_ID = mysqli_real_escape_string($conn, $Customer_ID);
        $Email = mysqli_real_escape_string($conn, $Email);
        $Mobile_Number = mysqli_real_escape_string($conn, $Mobile_Number);
        $Join_Date = mysqli_real_escape_string($conn, $Join_Date);

        $sql = "INSERT INTO customer (Customer_Name, Customer_ID, Email, Mobile_Number, Join_Date)
                VALUES ('$Customer_Name', '$Customer_ID', '$Email', '$Mobile_Number', '$Join_Date')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                alert('Customer successfully added!');
                window.location.href = 'add_customer.html';
            </script>";
        } else {
            echo "<script>
                alert('Error: " . mysqli_error($conn) . "');
                window.history.back();
            </script>";
        }
    } else {
        echo "<script>
            alert('Error: Missing form data.');
            window.history.back();
        </script>";
    }

    mysqli_close($conn);
} else {
    
    echo "Invalid request method.";
}
?>
