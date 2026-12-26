<?php
// =====================================================================
// login.php - administrator login (only the predefined admin can log in).
// ማስታወሻ: admin ብቻ ነው የሚገባው፤ ከተሳካ ወደ dashboard.php ይሄዳል።
// Legend: [NOTE] = explanation | [OPEN ..] = still on your carry-forward list (hint only) | [THINK] = question for you
// =====================================================================
// [NOTE] session_start() is required: on success we write into $_SESSION.
session_start();
// [NOTE] Holds one message under the key 'error' for the red box in the HTML below.
$errors = [];
// [NOTE] include_once gives us $conn (see connection.php).
include_once __DIR__ .'/connection.php';
// [NOTE] Run the block only when the page was requested with POST (the form was submitted).
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
  // [NOTE] trim() removes surrounding spaces.
  // [OPEN E3] htmlspecialchars() is an OUTPUT-escaping tool. Here it changes the value that is used for the
  //           database lookup. Where should escaping happen, and what does it do to a name like R&D?
  $username = trim(htmlspecialchars($_POST['user']));
  // [NOTE] The password is NOT trimmed or escaped on purpose: it must reach password_verify() exactly as typed.
  $password = $_POST['pass'];
    // [NOTE] Server-side empty check (HTML `required` can be bypassed).
    if(!empty($username) && !empty($password))
	{
	   // [OPEN E7] These length rules (> 5 and > 8 mean 6+ and 9+) are not in the exam paper and do not match the
	   //           HTML minlength (5 and 8). What happens to a correct 8-character password?
	   if(strlen($username) > 5 && strlen($password) > 8)//its not for exam just iam tried to check it!
	   {
	      // [NOTE] Prepared SELECT: the ? receives the username as DATA, so input like ' OR '1'='1 is harmless.
	      $sql = 'select * from admin where username = ?';
		  $stmt = $conn -> prepare($sql);
		  // [NOTE] prepare() returns false when the SQL cannot be prepared (classic mode).
		  // [OPEN E9] On PHP 8.1+ a failure throws an exception instead - so which branch below really runs?
		  if($stmt !== false){
		  $stmt -> bind_param('s',$username);
		  // [NOTE] execute() returns true/false in classic mode.
		  $e = $stmt -> execute();
		  if($e === true)
		  {   
		       // [NOTE] get_result() gives a mysqli_result; num_rows counts the matching rows.
		       $re = $stmt -> get_result();

		    // [NOTE] username has a UNIQUE key, so the result is 0 rows (no such admin) or exactly 1 row.
		    if($re -> num_rows == 1)
			{
			  // [NOTE] fetch_assoc() returns ONE row as an associative array (read it with $result['password']),
			  //        or NULL when no row is left.
			  $result = $re -> fetch_assoc();
			    // [NOTE] password_verify(plainPassword, storedHash) returns a real boolean (true/false, not 1/0).
			    //        The hash contains its own random salt + cost, so a plain == comparison can never work
			    //        (hashing the same password twice gives two different strings).
			    if(password_verify($password,$result['password']) === true)
				{
				  // [NOTE] A NEW session ID is issued right after the password is proven. true = delete the old session
				  //        file. This stops session fixation.
				  session_regenerate_id(true);
				  // [NOTE] Store only the username, never the password. dashboard.php checks that this key exists.
				  $_SESSION['admin'] = $result['username'];
				  // [NOTE] Redirect header. Without exit() the rest of this script would keep running after the
				  //        redirect has been sent.
				  header('location: dashboard.php');
				  exit();
				}
				else
				{
				  // [NOTE] The SAME wording is used for "wrong password" and "no such user", so an attacker cannot find
				  //        out which usernames exist (user enumeration).
				  $errors = ['error' => 'Username Or Password is Incorrect!!'];
				}
			}
			else
			{
			  $errors = ['error' => 'Username Or Password is Incorrect!!'];
			}
		  }
		  else
		  {
		     // [NOTE] execute() returned false: show a generic message, never the raw error.
		     $errors = ['error' => 'Server Error!!'];
		  }
		  }
		  else
		  {
		    // [NOTE] $conn->error = text of the last error on this connection. error_log() writes it into the log
		    //        file (see connection.php); the visitor only sees the generic message below, because raw SQL
		    //        errors reveal table and column names.
		    // [THINK] After a failed execute(), which is the better source: $conn->error or $stmt->error?
		    error_log($conn -> error);//specially u will deep teach me about this one
			$errors = ['error' => 'Database Error!'];
		  }
	   }
	   else
	   {
	     // [OPEN E7] Compare this wording with the other messages. Does it tell an attacker something
	     //           they did not already know?
	     $errors = ['error' => 'Username Or Password are Invalid!!'];
	   }
	}
	else
	{
	  $errors = ['error' => 'All Fields are Required!!'];
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Dessei Library</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="head">

    <nav class="nav">

        <a href="index.php" class="logo">
            <img src="myimg.jpg" alt="Library Logo">
            <span>Dessei Library</span>
        </a>

        <!-- [NOTE] Navigation. The exam paper names these links Home | Register | Login. -->
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php">Sign In</a>
            <a href="login.php">Admin</a>
        </div>

    </nav>

</header>

<main class="login-container">

    <!-- [NOTE] The form posts to this same page (action="#"). The field names user / pass are the keys in $_POST. -->
    <form class="login-box" action="#" method="post">

        <div class="form-logo">
            <img src="myimg.jpg" alt="Library Logo">
        </div>

        <h2>Admin Login</h2>

        <p class="subtitle">Welcome back, Administrator</p>
		<!-- [NOTE] Red message box: prints the single message stored in $errors['error']. -->
		<?php  if(!empty($errors)) { ?>
		<div class='msgerror'>
		<?=  $errors['error'] ; ?>
		</div>
		<?php } ?>

        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="user"
            placeholder="Enter username"
            required
            minlength="5"
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="pass"
            placeholder="Enter password"
            required
            minlength="8"
        >

        <button type="submit" class="btn submit-btn">
            Login
        </button>

        <p class="form-bottom">
            <a href="index.php">Back to Home</a>
        </p>

    </form>

</main>

</body>
</html>
