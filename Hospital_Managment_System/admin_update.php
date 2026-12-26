<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['updateid']) || !ctype_digit((string)$_GET['updateid'])) {
    header('location:admins.php');
    exit();
}

$id = (int)$_GET['updateid'];

$error     = "";
$invalid   = "";
$duplicate = "";

if (isset($_POST['update'])) {

    $uname = trim($_POST['uname']);
    $eml   = trim($_POST['eml']);
    $pass  = trim($_POST['pass']); // optional - only change password if filled in

    if (!empty($uname) && !empty($eml)) {

        if (filter_var($eml, FILTER_VALIDATE_EMAIL)) {

            if ($pass === '' || strlen($pass) >= 6) {

                $dup_sql  = "SELECT Id FROM Admins WHERE (Username=? OR Email=?) AND Id<>?";
                $dup_stmt = $conn->prepare($dup_sql);
                $dup_stmt->bind_param('ssi', $uname, $eml, $id);
                $dup_stmt->execute();
                $dup_result = $dup_stmt->get_result();

                if ($dup_result->num_rows == 0) {

                    if ($pass !== '') {
                        $hash = password_hash($pass, PASSWORD_DEFAULT);
                        $sql  = "UPDATE Admins SET Username=?, Email=?, Password=? WHERE Id=?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param('sssi', $uname, $eml, $hash, $id);
                    } else {
                        $sql  = "UPDATE Admins SET Username=?, Email=? WHERE Id=?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param('ssi', $uname, $eml, $id);
                    }
                    $stmt->execute();
                    $stmt->close();

                    // keep the session name in sync if this admin edited itself
                    if ($id === (int)$_SESSION['admin_id']) {
                        $_SESSION['admin'] = $uname;
                    }

                    header('location:admins.php');
                    exit();

                } else {
                    $duplicate = "This Username or Email is Already Used By Another Admin!";
                }

            } else {
                $invalid = "Password Must Be at Least 6 Characters";
            }

        } else {
            $invalid = "Please Enter a Valid Email Address";
        }

    } else {
        $error = "Username and Email Are Required!";
    }
}

$sql  = "SELECT * FROM Admins WHERE Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('location:admins.php');
    exit();
}

$row = $result->fetch_assoc();
$uname_val = isset($_POST['update']) ? $_POST['uname'] : $row['Username'];
$eml_val   = isset($_POST['update']) ? $_POST['eml']   : $row['Email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="admins.php">Back</a>
</nav>

<h1 class="page-title">Update Admin</h1>

<div class="card" style="max-width:520px;">
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>

    <form method="post">
        <table class="edit-table">
            <tr><td>Id:-</td><td><input type="number" value="<?php echo htmlspecialchars($id); ?>" readonly></td></tr>
            <tr><td>Username:-</td><td><input type="text" name="uname" value="<?php echo htmlspecialchars($uname_val); ?>" required></td></tr>
            <tr><td>Email:-</td><td><input type="email" name="eml" value="<?php echo htmlspecialchars($eml_val); ?>" required></td></tr>
            <tr><td>New Password:-</td><td><input type="password" name="pass" placeholder="Leave blank to keep current password"></td></tr>
            <tr><td>Reg_Date:-</td><td><input type="text" value="<?php echo htmlspecialchars($row['Reg_Date']); ?>" disabled></td></tr>
            <tr><td colspan="2" style="text-align:center;"><button type="submit" name="update">Update</button></td></tr>
        </table>
    </form>
</div>

</body>
</html>
