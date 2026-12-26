<?php
session_start();

// 1ኛ ጊዜ ከሆነ, counter ፍጠር
if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
}

$max_attempts = 3;
$lockout_time = 60;   // 60 ሰከንድ

// ------------------------------------------------------
// Step 1: Lockout ውስጥ ነው? (ቀድሞ 3 ጊዜ ተሳስቶ ነበር?)
// ------------------------------------------------------
if ($_SESSION['attempts'] >= $max_attempts) {
    $elapsed = time() - $_SESSION['last_attempt'];

    if ($elapsed < $lockout_time) {
        $remaining = $lockout_time - $elapsed;
        die("Too many failed attempts. Try again in $remaining seconds.");
    } else {
        $_SESSION['attempts'] = 0;   // Lockout ጊዜ አልቋል -> እንደገና ፍቀድ
    }
}

// ------------------------------------------------------
// Step 2: Normal Login Logic
// ------------------------------------------------------
if (isset($_POST['login'])) {
    $uname = trim($_POST['un']);
    $pass  = trim($_POST['pas']);

    if ($uname == 'aminu' && $pass == '1234') {   // (real project ላይ DB+password_verify)
        $_SESSION['attempts'] = 0;   // ✅ ስኬታማ -> counter ዳግም 0
        echo "Login successful!";
    } else {
        $_SESSION['attempts']++;              // ❌ ተሳስቷል -> counter ጨምር
        $_SESSION['last_attempt'] = time();   // መቼ እንደተሳሳተ መዝግብ
        $left = $max_attempts - $_SESSION['attempts'];
        echo "Invalid login. $left attempts left.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Sign In</title>
</head>
<body>
 <form action="" method="post" accept-charset="utf-8">
  Username :-
  <input type="text" name="un" placeholder="Username" required>
  <br>
  Password :-
  <input type="password" name="pas" placeholder="Password" required>
  <br><br>
  <input type="submit" name="login" value="login">
 </form>
  
</body>
</html>