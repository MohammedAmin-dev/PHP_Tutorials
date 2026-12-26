<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['updateid']) || !ctype_digit((string)$_GET['updateid'])) {
    header('location:patients.php');
    exit();
}

$id = (int)$_GET['updateid'];

$error     = "";
$invalid   = "";
$duplicate = "";
$sucssess  = "";

// ---------- handle the update submission ----------
if (isset($_POST['update'])) {

    $cno = trim($_POST['cno']);
    $name = trim($_POST['name']);
    $eml  = trim($_POST['eml']);
    $pno  = trim($_POST['pno']);

    if (!empty($cno) && !empty($name) && !empty($pno)) {

        if (ctype_digit($cno)) {

            if (ctype_digit($pno)) {

                if (strlen($cno) >= 4) {

                    if ($eml === '' || filter_var($eml, FILTER_VALIDATE_EMAIL)) {

                        // Duplicate check: same Card No / Phone / Email
                        // used by a DIFFERENT patient (P_Id != this one)
                        $dup_sql = "SELECT P_Id FROM Patients
                                    WHERE (P_CardNo=? OR P_PhoneNo=?" .
                                    ($eml !== '' ? " OR P_Email=?" : "") .
                                    ") AND P_Id<>?";
                        $dup_stmt = $conn->prepare($dup_sql);
                        if ($eml !== '') {
                            $dup_stmt->bind_param('issi', $cno, $pno, $eml, $id);
                        } else {
                            $dup_stmt->bind_param('isi', $cno, $pno, $id);
                        }
                        $dup_stmt->execute();
                        $dup_result = $dup_stmt->get_result();

                        if ($dup_result->num_rows == 0) {

                            $sql = "UPDATE Patients
                                    SET P_CardNo=?, P_Name=?, P_Email=?, P_PhoneNo=?
                                    WHERE P_Id=?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param('isssi', $cno, $name, $eml, $pno, $id);
                            $stmt->execute();
                            $stmt->close();

                            header('location:patients.php');
                            exit();

                        } else {
                            $duplicate = "This Card No, Phone No, or Email is Already Used By Another Patient!";
                        }

                    } else {
                        $invalid = "Please Enter a Valid Email Address";
                    }

                } else {
                    $invalid = "Card No Must Be at Least 4 Digits";
                }

            } else {
                $invalid = "Phone No is Invalid";
            }

        } else {
            $invalid = "Card No is Invalid";
        }

    } else {
        $error = "All Fields Are Required!";
    }
}

// ---------- load the current row to fill the form ----------
$sql  = "SELECT * FROM Patients WHERE P_Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('location:patients.php');
    exit();
}

// keep whatever the user just typed if the update failed validation,
// otherwise show the current database values
$row = $result->fetch_assoc();
$cno_val  = isset($_POST['update']) ? $_POST['cno']  : $row['P_CardNo'];
$name_val = isset($_POST['update']) ? $_POST['name'] : $row['P_Name'];
$eml_val  = isset($_POST['update']) ? $_POST['eml']  : $row['P_Email'];
$pno_val  = isset($_POST['update']) ? $_POST['pno']  : $row['P_PhoneNo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="patients.php">Back</a>
</nav>

<h1 class="page-title">Update Registered Patient</h1>

<div class="card" style="max-width:520px;">

    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>
    <p class="msg-ok"><?php echo htmlspecialchars($sucssess); ?></p>

    <form method="post">
        <table class="edit-table">
            <tr>
                <td>P_Id:-</td>
                <td><input type="number" value="<?php echo htmlspecialchars($id); ?>" readonly></td>
            </tr>
            <tr>
                <td>Card No:-</td>
                <td><input type="number" name="cno" value="<?php echo htmlspecialchars($cno_val); ?>" required></td>
            </tr>
            <tr>
                <td>P_Name:-</td>
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($name_val); ?>" required></td>
            </tr>
            <tr>
                <td>P_Email:-</td>
                <td><input type="email" name="eml" value="<?php echo htmlspecialchars($eml_val); ?>"></td>
            </tr>
            <tr>
                <td>P_Phone No:-</td>
                <td><input type="tel" name="pno" value="<?php echo htmlspecialchars($pno_val); ?>" required></td>
            </tr>
            <tr>
                <td>Reg_Date:-</td>
                <td><input type="text" value="<?php echo htmlspecialchars($row['Reg_Date']); ?>" disabled></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center;">
                    <button type="submit" name="update">Update</button>
                </td>
            </tr>
        </table>
    </form>

</div>

</body>
</html>
