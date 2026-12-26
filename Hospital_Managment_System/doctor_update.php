<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['updateid']) || !ctype_digit((string)$_GET['updateid'])) {
    header('location:doctors.php');
    exit();
}

$id = (int)$_GET['updateid'];

$error     = "";
$invalid   = "";
$duplicate = "";

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $eml  = trim($_POST['eml']);
    $pno  = trim($_POST['pno']);
    $spe  = trim($_POST['spe']);

    if (!empty($name) && !empty($eml) && !empty($pno) && !empty($spe)) {

        if (filter_var($eml, FILTER_VALIDATE_EMAIL)) {

            if (ctype_digit($pno)) {

                $dup_sql  = "SELECT D_Id FROM Doctors WHERE (D_Email=? OR D_PhoneNo=?) AND D_Id<>?";
                $dup_stmt = $conn->prepare($dup_sql);
                $dup_stmt->bind_param('ssi', $eml, $pno, $id);
                $dup_stmt->execute();
                $dup_result = $dup_stmt->get_result();

                if ($dup_result->num_rows == 0) {

                    $sql  = "UPDATE Doctors SET D_Name=?, D_Email=?, D_PhoneNo=?, D_Specialization=? WHERE D_Id=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('ssisi', $name, $eml, $pno, $spe, $id);
                    $stmt->execute();
                    $stmt->close();

                    header('location:doctors.php');
                    exit();

                } else {
                    $duplicate = "This Email or Phone No is Already Used By Another Doctor!";
                }

            } else {
                $invalid = "Phone No is Invalid";
            }

        } else {
            $invalid = "Please Enter a Valid Email Address";
        }

    } else {
        $error = "All Fields Are Required!";
    }
}

$sql  = "SELECT * FROM Doctors WHERE D_Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('location:doctors.php');
    exit();
}

$row = $result->fetch_assoc();
$name_val = isset($_POST['update']) ? $_POST['name'] : $row['D_Name'];
$eml_val  = isset($_POST['update']) ? $_POST['eml']  : $row['D_Email'];
$pno_val  = isset($_POST['update']) ? $_POST['pno']  : $row['D_PhoneNo'];
$spe_val  = isset($_POST['update']) ? $_POST['spe']  : $row['D_Specialization'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="doctors.php">Back</a>
</nav>

<h1 class="page-title">Update Doctor</h1>

<div class="card" style="max-width:520px;">
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>

    <form method="post">
        <table class="edit-table">
            <tr><td>D_Id:-</td><td><input type="number" value="<?php echo htmlspecialchars($id); ?>" readonly></td></tr>
            <tr><td>D_Name:-</td><td><input type="text" name="name" value="<?php echo htmlspecialchars($name_val); ?>" required></td></tr>
            <tr><td>D_Email:-</td><td><input type="email" name="eml" value="<?php echo htmlspecialchars($eml_val); ?>" required></td></tr>
            <tr><td>D_PhoneNo:-</td><td><input type="tel" name="pno" value="<?php echo htmlspecialchars($pno_val); ?>" required></td></tr>
            <tr><td>Specialization:-</td><td><input type="text" name="spe" value="<?php echo htmlspecialchars($spe_val); ?>" required></td></tr>
            <tr><td>Reg_Date:-</td><td><input type="text" value="<?php echo htmlspecialchars($row['Reg_Date']); ?>" disabled></td></tr>
            <tr><td colspan="2" style="text-align:center;"><button type="submit" name="update">Update</button></td></tr>
        </table>
    </form>
</div>

</body>
</html>
