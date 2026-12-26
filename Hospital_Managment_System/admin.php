<?php
// session_start() must be the very first thing that can send
// output, that's why it comes before include('conn.php').
session_start();
include('conn.php');

$wrong     = '';
$wrongpass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {

    $unameoreml = trim($_POST['uname']);
    $pass       = trim($_POST['pass']);

    if (!empty($unameoreml) && !empty($pass)) {

        $sql  = "SELECT * FROM Admins WHERE (Username=? OR Email=?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $unameoreml, $unameoreml);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $row = $result->fetch_assoc();

            // password_verify() checks the typed password against the
            // hash stored in the database - never compare with ==
            if (password_verify($pass, $row['Password'])) {

                $_SESSION['admin']    = $row['Username'];
                $_SESSION['admin_id'] = $row['Id'];
                header('location:display.php');
                exit();

            } else {
                $wrongpass = '❌ Wrong Password';
            }

        } else {
            $wrong = '❌ Wrong Username or E-mail';
        }

    } else {
        $wrong = 'All Fields Are Required!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="page-title">Welcome to Dessei General Hospital</h1>

<div class="card">
    <h1>Sign In</h1>

    <p class="msg-error"><?php echo htmlspecialchars($wrong); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($wrongpass); ?></p>

    <form method="post">
        <input type="text" name="uname" placeholder="🙇 Username or Email" required>
        <br>
        <input type="password" name="pass" placeholder="🔐 Password" required>
        <br><br>
        <button type="submit" name="login" class="btn-block">Login</button>
    </form>
    <br>
    <a href="index.php">Home</a>
</div>

</body>
</html>
