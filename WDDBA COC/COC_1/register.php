<?php
// =====================================================================
// register.php - public registration form: validates input, then INSERTs a member.
// ማስታወሻ: ማንኛውም ሰው እዚህ ይመዘገባል፤ ዳታው በ members table ውስጥ ይቀመጣል።
// Legend: [NOTE] = explanation | [OPEN ..] = still on your carry-forward list (hint only) | [THINK] = question for you
// =====================================================================
// [NOTE] session_start() joins/creates the session. This page never reads $_SESSION, so it is not needed.
session_start();
// [NOTE] include_once runs connection.php one time and gives us $conn.
//        __DIR__ = absolute folder of THIS file, so the path works from anywhere.
include_once __DIR__.'/connection.php';
// [NOTE] Two empty arrays. The HTML below checks !empty() to decide whether to show a message box.
//        Each one holds a single message under a fixed key ('error' / 'suc').
$errors = [];
$success = [];
// [NOTE] The button is name="submit": it appears in $_POST only after the form was sent,
//        so isset($_POST['submit']) means "the user pressed Register".
if(isset($_POST['submit']))
{
  // [NOTE] $_POST is a SUPERGLOBAL (usable everywhere, no `global` keyword). $name is an ordinary
  //        variable of this script. trim() removes spaces at both ends. Treat EVERY $_POST value as untrusted.
  $name = trim($_POST['name']);#twll me deepky about all php variables type global superglobal how can acsess them deeply
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  //empty check it have browser based empty check validation but its not enough
   // [NOTE] Server-side empty check: the HTML `required` attribute can be bypassed (DevTools, curl).
   // [OPEN E13 optional] Everything below is nested 8 levels deep (a pyramid). Which pattern from your
   //           earlier courses (errors array / early exit) would flatten it?
   if(!empty($name) && !empty($email) && !empty($phone))
  {
     //streng lwngth of name
	 // [NOTE] strlen() counts BYTES. An Amharic letter is 3 bytes in UTF-8, while the browser's
	 //        minlength counts characters.
	 // [OPEN E7] The rule >= 8 is not in the exam paper. Where does it help, and where does it reject a real person?
	 if(strlen($name) >= 8)#7 and less reject
	 {
	    // [NOTE] filter_var() returns the FILTERED VALUE (the email string) on success and FALSE on failure,
	    //        not true. That is why we compare with !== false.
	    if(filter_var($email,FILTER_VALIDATE_EMAIL)  !==  false)#filter var not return true or false why i use by if?
		{
		  //duplicate check
		  // [NOTE] Duplicate check #1 (email). A prepared statement has 3 steps:
		  //    prepare(): send the SQL with a ? placeholder
		  //    bind_param(): attach the value as DATA, never as SQL  (this is what stops SQL injection)
		  //    execute(): run it.
		  // [NOTE] The first bind_param argument has ONE letter per ? : i = int, d = double, s = string, b = blob.
		  $sql_eml_check = 'select email from members where email = ?';
		  $stmt = $conn -> prepare($sql_eml_check);
		  $stmt -> bind_param('s',$email);
		  // [NOTE] execute() returns true/false in classic mode. [OPEN E9] On PHP 8.1+ it throws instead.
		  $e = $stmt -> execute();
		  if($e == true){
		  // [NOTE] get_result() returns a mysqli_result object (needs the mysqlnd driver), or false on failure.
		  $r=  $stmt ->get_result();
		  // [NOTE] num_rows === 0  ->  no member uses this email yet.
		  if($r -> num_rows === 0 )
		  {
		    // [NOTE] close() frees the statement so the variable $stmt can be reused for the next query.
		    $stmt -> close();
		   //str pos @ not required bwcuse emaul already erified
		   // [NOTE] strpos() returns the POSITION of '@' (an int - 0 is possible) or FALSE, so we need !== false.
		   //        filter_var already proved an '@' exists; the exam paper still asks for the check explicitly.
		   if(strpos($email,'@') !== false)#is this function rwturntrue or false like filter var
		   {
		      //phone dupkicate check
			  // [NOTE] Duplicate check #2 (phone). The phone is bound as 's' (string): binding it as 'i' would turn
			  //        "0912345678" into the number 912345678 and silently lose the leading 0.
			  $phone_check = 'select phone from members where phone = ?';
			  
			  $stmt = $conn -> prepare($phone_check);
			  $stmt -> bind_param('s',$phone);
			  $re = $stmt -> execute();
			  if($re === true){
			    $res = $stmt -> get_result();
				if($res -> num_rows === 0){
			  // [NOTE] The INSERT: three ? placeholders -> bind_param('sss', ...) = three strings.
			  //        member_id and the registration time are filled in automatically by the database.
			  $sql = 'insert into members(full_name,email,phone)
			  values(?,?,?)';
			  $stmt = $conn -> prepare($sql);
			  $stmt -> bind_param('sss',$name,$email,$phone);
			  // [NOTE] execute() = "the statement ran without error". It does not by itself prove that a row was added.
			  $s = $stmt -> execute();#stmt exacute can return true or false!;
			  
			  
			  // [NOTE] affected_rows = rows changed by the INSERT (must be exactly 1; it is -1 when the query failed).
			  if($s === true && $stmt -> affected_rows === 1)
			  {
			  
			  
			  
			   // [NOTE] Success message for the green box in the HTML below.
			   $success = ['suc' =>'Your Account is Created Succsessfully!✅'];
			  }
			  else
			  {
			       // [NOTE] Check-then-insert has a gap: two visitors can pass the SELECT check at the same moment
			       //        (time-of-check to time-of-use). The UNIQUE keys in the table are the final guard.
			       // [THINK] If the database refuses an INSERT because of a UNIQUE key (MySQL error 1062), which key was it?
			       $errors = ['error' => 'Error, Plese Try Again!!'];
			  }
			  }
			  else
			  {
			    $errors = ['error' => 'This Phone Is Already Registerd!'];
			  }
			  }
		   }
		   else
		   {
		        $errors = ['error' => 'Invalid Email!!'];
		   }
		   }
		   else
		   {
		     $errors = ['error' => 'This Email Is Already Registerd!'];
		   }
		   }
		}
		else
		{
		     $errors = ['error' => 'Invalid Email Adress!!'];
		}
		
		} 
	 
	 else
	 {
	       $errors = ['error' => 'Invalid Name!!'];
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

    <!-- [OPEN N3] The tab title says "Sign In", but this page registers members. -->
    <title>Sign In | Dessei Library</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="head">

    <!-- [NOTE] Navigation. The exam paper names these links Home | Register | Login. -->
    <nav class="nav">

        <a href="index.php" class="logo">
            <img src="myimg.jpg" alt="Library Logo">
            <span>Dessei Library</span>
        </a>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php">Sign In</a>
            <a href="login.php">Admin</a>
        </div>

    </nav>

</header>

<main class="form-container">

    <!-- [NOTE] action="#" posts back to this same page; method="POST" puts the values in the request body ($_POST), not in the URL. -->
    <form class="form-box" action="#" method="POST">

        <div class="form-logo">
            <img src="myimg.jpg" alt="Library Logo">
        </div>

        <h2>Create Your Account</h2>

        <p class="subtitle">Join our library community</p>
		<!-- [NOTE] Message boxes: the short echo tag prints $errors['error'] / $success['suc']. -->
		<!-- [NOTE] They are fixed texts (not user input), so no escaping is needed here. If you ever print user input, escape it. -->
		<?php if(!empty($errors)){  ?>
		<div class='msgerror'>
		<?=  $errors['error']; ?>
		</div>
		<?php  } if(!empty($success['suc'])) { ?>
		<div class='msgsucess'>
		<?= $success['suc']; ?>
		</div>
		<?php  }?>

        <label for="fullname">Full Name</label>

        <!-- [NOTE] The name attribute is the key in $_POST (name="name" -> $_POST['name']). required/minlength work in the browser only. -->
        <input
            type="text"
            id="fullname"
            name="name"
            placeholder="Enter your full name"
            required
            minlength="8"
        >

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="example@gmail.com"
            required
        >

        <label for="phone">Phone Number</label>

        <!-- [NOTE] pattern="09[0-9]{8}" is a browser-side regular expression only; the server does not re-check the phone format. -->
        <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="09XXXXXXXX"
            pattern="09[0-9]{8}"
            title="Enter a valid 10-digit phone number starting with 09"
            required
        >

        <!-- [NOTE] name='submit' is exactly what isset($_POST['submit']) looks for at the top of this file. -->
        <button type="submit" name='submit' class="btn submit-btn">
            Register
        </button>

        <p class="form-bottom">
            Already registered?
            <a href="login.php">Login</a>
        </p>

    </form>

</main>

<footer class="footer">
    <p>&copy; 2026 Dessei Community Library.</p>
</footer>

</body>
</html>
