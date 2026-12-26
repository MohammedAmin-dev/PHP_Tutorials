<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['updateid']) || !ctype_digit((string)$_GET['updateid'])) {
    header('location:employees.php');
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
    $dept = trim($_POST['dept']);

    if (!empty($name) && !empty($eml) && !empty($pno) && !empty($dept)) {

        if (filter_var($eml, FILTER_VALIDATE_EMAIL)) {

            if (ctype_digit($pno)) {

                $dup_sql  = "SELECT E_Id FROM Employees WHERE (E_Email=? OR E_PhoneNo=?) AND E_Id<>?";
                $dup_stmt = $conn->prepare($dup_sql);
                $dup_stmt->bind_param('ssi', $eml, $pno, $id);
                $dup_stmt->execute();
                $dup_result = $dup_stmt->get_result();

                if ($dup_result->num_rows == 0) {

                    $sql  = "UPDATE Employees SET E_Name=?, E_Email=?, E_PhoneNo=?, Department=? WHERE E_Id=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('ssisi', $name, $eml, $pno, $dept, $id);
                    $stmt->execute();
                    $stmt->close();

                    header('location:employees.php');
                    exit();

                } else {
                    $duplicate = "This Email or Phone No is Already Used By Another Employee!";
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

$sql  = "SELECT * FROM Employees WHERE E_Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('location:employees.php');
    exit();
}

$row = $result->fetch_assoc();
$name_val = isset($_POST['update']) ? $_POST['name'] : $row['E_Name'];
$eml_val  = isset($_POST['update']) ? $_POST['eml']  : $row['E_Email'];
$pno_val  = isset($_POST['update']) ? $_POST['pno']  : $row['E_PhoneNo'];
$dept_val = isset($_POST['update']) ? $_POST['dept'] : $row['Department'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="employees.php">Back</a>
</nav>

<h1 class="page-title">Update Employee</h1>

<div class="card" style="max-width:520px;">
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>

    <form method="post">
        <table class="edit-table">
            <tr><td>E_Id:-</td><td><input type="number" value="<?php echo htmlspecialchars($id); ?>" readonly></td></tr>
            <tr><td>E_Name:-</td><td><input type="text" name="name" value="<?php echo htmlspecialchars($name_val); ?>" required></td></tr>
            <tr><td>E_Email:-</td><td><input type="email" name="eml" value="<?php echo htmlspecialchars($eml_val); ?>" required></td></tr>
            <tr><td>E_PhoneNo:-</td><td><input type="tel" name="pno" value="<?php echo htmlspecialchars($pno_val); ?>" required></td></tr>
            <tr><td>Department:-</td><td><input type="text" name="dept" value="<?php echo htmlspecialchars($dept_val); ?>" required></td></tr>
            <tr><td>Reg_Date:-</td><td><input type="text" value="<?php echo htmlspecialchars($row['Reg_Date']); ?>" disabled></td></tr>
            <tr><td colspan="2" style="text-align:center;"><button type="submit" name="update">Update</button></td></tr>
        </table>
    </form>
</div>

</body>
</html>
