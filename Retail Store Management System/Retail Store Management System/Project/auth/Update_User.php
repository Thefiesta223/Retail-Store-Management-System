<?php
include 'conf.php';

$Username = $Password = $UserType = $Email = $NIC = $Phone_Number = $Users_ID = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get values from POST
    $Users_ID     = $_POST['Users_ID'] ?? '';
    $Username     = $_POST['Username'] ?? '';
    $Password     = $_POST['Password'] ?? '';
    $UserType     = $_POST['User_Type'] ?? '';
    $Email        = $_POST['Email'] ?? '';
    $NIC          = $_POST['NIC'] ?? '';
    $Phone_Number = $_POST['Phone_Number'] ?? '';

    
    $sql = "UPDATE users SET Username=?, Password=?, UserType=? WHERE Users_ID=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $Username, $Password, $UserType, $Users_ID);

    if (mysqli_stmt_execute($stmt)) {
        
        $sql_role = "";
        $UserTypeLower = strtolower($UserType);

        switch ($UserTypeLower) {
            case 'manager':
                $sql_role = "UPDATE manager SET Email=?, NIC=?, Phone_Number=? WHERE Users_ID=?";
                break;
            case 'owner':
                $sql_role = "UPDATE owners SET Email=?, NIC=?, Phone_Number=? WHERE Users_ID=?";
                break;
            case 'cashier':
                $sql_role = "UPDATE cashier SET Email=?, NIC=?, Phone_Number=? WHERE Users_ID=?";
                break;
            case 'staff':
                $sql_role = "UPDATE staff SET Email=?, NIC=?, Phone_Number=? WHERE Users_ID=?";
                break;
            case 'driver':
                $sql_role = "UPDATE driver SET Email=?, NIC=?, Phone_Number=? WHERE Users_ID=?";
                break;
            default:
                echo "<script>alert('Invalid User Type selected.'); window.history.back();</script>";
                exit();
        }

        if (!empty($sql_role)) {
            $stmt_role = mysqli_prepare($conn, $sql_role);
            mysqli_stmt_bind_param($stmt_role, "ssss", $Email, $NIC, $Phone_Number, $Users_ID);
            if (!mysqli_stmt_execute($stmt_role)) {
                echo "<script>alert('Role-specific update failed: " . mysqli_error($conn) . "'); window.history.back();</script>";
                exit();
            }
            mysqli_stmt_close($stmt_role);
        }

        echo "<script>alert('User successfully updated!'); window.location.href='viewuserupdate.php';</script>";
        exit();

    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
        exit();
    }
    mysqli_stmt_close($stmt);

} else if (isset($_GET['Users_ID'])) {
    
    $Users_ID = $_GET['Users_ID'];

    $sql = "SELECT * FROM users WHERE Users_ID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $Users_ID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $Username = htmlspecialchars($row['Username']);
        $Password = htmlspecialchars($row['Password']);
        $UserType = htmlspecialchars($row['UserType']);

       
        $roleTable = strtolower($UserType);
        if (in_array($roleTable, ['manager', 'owner', 'cashier', 'staff', 'driver'])) {
            $sql_role = "SELECT Email, NIC, Phone_Number FROM $roleTable WHERE Users_ID = ?";
            $stmt_role = mysqli_prepare($conn, $sql_role);
            mysqli_stmt_bind_param($stmt_role, "s", $Users_ID);
            mysqli_stmt_execute($stmt_role);
            $result_role = mysqli_stmt_get_result($stmt_role);
            if ($roleData = mysqli_fetch_assoc($result_role)) {
                $Email = htmlspecialchars($roleData['Email']);
                $NIC = htmlspecialchars($roleData['NIC']);
                $Phone_Number = htmlspecialchars($roleData['Phone_Number']);
            }
            mysqli_stmt_close($stmt_role);
        }
    } else {
        echo "<script>alert('User not found'); window.history.back();</script>";
        exit();
    }

    mysqli_stmt_close($stmt);
} else {
    echo "<script>alert('No user ID provided'); window.history.back();</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="Add_Item.css" />
    <title>Update User</title>
</head>
<body>
<div class="button-container">
  <a href="javascript:history.back()" class="back-button">← Back</a>
</div>
<div class="container">
  <h2 class="form-title">Update User</h2>

  <form action="Update_User.php" method="post">
    <label for="Username">Username</label>
    <input id="Username" type="text" name="Username" value="<?= $Username ?>" required />

    <label for="NIC">NIC</label>
    <input id="NIC" type="text" name="NIC" value="<?= $NIC ?>" required />

    <label for="Phone_Number">Phone</label>
    <input id="Phone_Number" type="tel" name="Phone_Number" value="<?= $Phone_Number ?>" pattern="[0-9]{10}" required />
    <small>(10-digit number)</small>

    <label for="User_Type">User Type</label>
    <select id="User_Type" name="User_Type" required>
      <option value="">--Select User Type--</option>
      <option value="manager" <?= $UserType == 'manager' ? 'selected' : '' ?>>Manager</option>
      <option value="owner" <?= $UserType == 'owner' ? 'selected' : '' ?>>Owner</option>
      <option value="cashier" <?= $UserType == 'cashier' ? 'selected' : '' ?>>Cashier</option>
      <option value="staff" <?= $UserType == 'staff' ? 'selected' : '' ?>>Staff</option>
      <option value="driver" <?= $UserType == 'driver' ? 'selected' : '' ?>>Driver</option>
    </select>

    <label for="Email">Email</label>
    <input id="Email" type="email" name="Email" value="<?= $Email ?>" required />

    <label for="Password">Password</label>
    <input id="Password" type="password" name="Password" value="<?= $Password ?>" required />

    <label for="Users_ID">User ID</label>
    <input id="Users_ID" type="text" name="Users_ID" value="<?= $Users_ID ?>" readonly />

    <input type="submit" name="submit" value="UPDATE">
  </form>
</div>
</body>
</html>

