<?php 
include 'conf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Schedule_ID = trim($_POST['Schedule_ID']);
    $NIC         = trim($_POST['NIC']);
    $Name        = trim($_POST['Name']);
    $Address     = trim($_POST['Address']);
    $Dates       = trim($_POST['Dates']);

    $sql = "UPDATE schedule
            SET NIC = '$NIC',
                Name = '$Name',
                Address = '$Address',
                Dates = '$Dates'
            WHERE Schedule_ID = '$Schedule_ID'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Assign Delivery successfully updated!');
            window.location.href = 'assviewupdate.php';
        </script>";
    } else {
        echo "<script>
            alert('Error: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }

    mysqli_close($conn);
} else {
  
    if (isset($_GET['Schedule_ID'])) {
        $Schedule_ID = $_GET['Schedule_ID'];

        $sql = "SELECT * FROM schedule WHERE Schedule_ID = '$Schedule_ID'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
        } else {
            echo "<script>
                alert('Assign Delivery record not found.');
                window.location.href = 'assviewupdate.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Schedule_ID not provided.');
            window.location.href = 'assviewupdate.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Assign Delivery</title>
    <link rel="stylesheet" href="AddDelivery.css" />
</head>
<body>

<div class="button-container">
    <a href="javascript:history.back()" class="back-button">← Back</a>
</div>

<div class="container">
    <h2 class="form-title">Update Assign Delivery</h2>

    <form method="POST">
        <input type="hidden" name="Schedule_ID" value="<?php echo htmlspecialchars($row['Schedule_ID']); ?>">

        <label for="NIC">NIC :</label>
        <input id="NIC" type="text" name="NIC" value="<?php echo htmlspecialchars($row['NIC']); ?>" required>

        <label for="Name">Name :</label>
        <input id="Name" type="text" name="Name" value="<?php echo htmlspecialchars($row['Name']); ?>" required>

        <label for="Address">Address :</label>
        <input id="Address" type="text" name="Address" value="<?php echo htmlspecialchars($row['Address']); ?>" required>

        <label for="Dates">Date :</label>
        <input id="Dates" type="date" name="Dates" value="<?php echo htmlspecialchars($row['Dates']); ?>" required>

        <input type="submit" value="UPDATE">
    </form>
</div>

</body>
</html>
