<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$error     = "";
$invalid   = "";
$duplicate = "";
$sucssess  = "";

if (isset($_POST['reg'])) {

    $name = trim($_POST['name']);
    $eml  = trim($_POST['eml']);
    $pno  = trim($_POST['pno']);
    $dept = trim($_POST['dept']);

    if (!empty($name) && !empty($eml) && !empty($pno) && !empty($dept)) {

        if (filter_var($eml, FILTER_VALIDATE_EMAIL)) {

            if (ctype_digit($pno)) {

                $dup_sql  = "SELECT E_Id FROM Employees WHERE E_Email=? OR E_PhoneNo=?";
                $dup_stmt = $conn->prepare($dup_sql);
                $dup_stmt->bind_param('ss', $eml, $pno);
                $dup_stmt->execute();
                $dup_result = $dup_stmt->get_result();

                if ($dup_result->num_rows == 0) {

                    $sql  = "INSERT INTO Employees (E_Name, E_Email, E_PhoneNo, Department) VALUES (?,?,?,?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('ssis', $name, $eml, $pno, $dept);
                    $stmt->execute();
                    $stmt->close();

                    $sucssess = 'Employee Added Sucssesfully 🔔';

                } else {
                    $duplicate = "This Email or Phone No is Already Registered!";
                }

            } else {
                $invalid = "Phone No is Invalid";
            }

        } else {
            $invalid = "Please Enter a Valid Email Address";
        }

    } else {
        $error = 'All Fields Are Required!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="employees.php">Back</a>
</nav>

<h1 class="page-title">Add New Employee</h1>

<div class="card">
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>
    <p class="msg-ok"><?php echo htmlspecialchars($sucssess); ?></p>

    <form method="post">
        Full Name:-
        <input type="text" name="name" placeholder="Full Name" required>
        <br>
        Email Address:-
        <input type="email" name="eml" placeholder="Email Address" required>
        <br>
        Phone Number:-
        <input type="tel" name="pno" placeholder="Phone No" minlength="10" required>
        <br>
        Department:-
        <input type="text" name="dept" placeholder="Department" required>
        <br><br>
        <button type="submit" name="reg">Add Employee</button>
    </form>
</div>

</body>
</html>
