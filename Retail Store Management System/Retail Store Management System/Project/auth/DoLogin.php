<?php
include('conf.php');

if (isset($_POST['submit'])) {
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];
    $UserType = $_POST['UserType'];


    $stmt = $conn->prepare("SELECT * FROM users WHERE Username = ? AND Password = ? AND UserType = ?");
    $stmt->bind_param("sss", $Username, $Password, $UserType);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        switch ($UserType) {
            case 'Manager':
                header("Location: Manager.html");
                break;
            case 'Owner':
                header("Location: Owner.html");
                break;
            case 'Cashier':
                header("Location: Cashier.html");
                break;
            case 'Staff':
                header("Location: Staff.html");
                break;
            case 'Driver':
                header("Location: Driver.html");
                break;
            default:
                header("Location: login.html");
                break;
        }
        exit();
    } else {
        echo '<script>
            alert("Login failed. Invalid username, password, or user type.");
            window.location.href = "login.html";
        </script>';
    }
}
?>
