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

    $uname = trim($_POST['uname']);
    $eml   = trim($_POST['eml']);
    $pass  = trim($_POST['pass']);

    if (!empty($uname) && !empty($eml) && !empty($pass)) {

        if (filter_var($eml, FILTER_VALIDATE_EMAIL)) {

            if (strlen($pass) >= 6) {

                $dup_sql  = "SELECT Id FROM Admins WHERE Username=? OR Email=?";
                $dup_stmt = $conn->prepare($dup_sql);
                $dup_stmt->bind_param('ss', $uname, $eml);
                $dup_stmt->execute();
                $dup_result = $dup_stmt->get_result();

                if ($dup_result->num_rows == 0) {

                    $hash = password_hash($pass, PASSWORD_DEFAULT);

                    $sql  = "INSERT INTO Admins (Username, Email, Password) VALUES (?,?,?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('sss', $uname, $eml, $hash);
                    $stmt->execute();
                    $stmt->close();

                    $sucssess = 'Admin Added Sucssesfully 🔔';

                } else {
                    $duplicate = "This Username or Email is Already Used!";
                }

            } else {
                $invalid = "Password Must Be at Least 6 Characters";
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
    <title>Add Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="admins.php">Back</a>
</nav>

<h1 class="page-title">Add New Admin</h1>

<div class="card">
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>
    <p class="msg-ok"><?php echo htmlspecialchars($sucssess); ?></p>

    <form method="post">
        Username:-
        <input type="text" name="uname" placeholder="Username" required>
        <br>
        Email Address:-
        <input type="email" name="eml" placeholder="Email Address" required>
        <br>
        Password:-
        <input type="password" name="pass" placeholder="Password (min 6 chars)" required>
        <br><br>
        <button type="submit" name="reg">Add Admin</button>
    </form>
</div>

</body>
</html>
