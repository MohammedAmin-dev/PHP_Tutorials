<?php
session_start();
if(!isset($_SESSION['block']))
{
  $_SESSION['block'] = 0;
}
$max = 3;
$limit = 120;#120 seconds
if($_SESSION['block'] >= $max)#if session is greterthan or equal from 3
{
  $elpased = time() - $_SESSION['last'];
  if($elpased < $limit)#its smaller than my limit
  {
    $remaining = $limit - $elpased;
		header('Refresh:0; url=login2.php?too many attempts');

	exit("<h1 style='color:red;'>Too Many Attempts!.Plese Try Again In $remaining Seconds</h1>");
  }
  $_SESSION['block'] = 0;
}

if(isset($_POST['login']))
{
  $username = trim($_POST['un']);
  $password = trim($_POST['pas']);
  if($username == 'aminu' && $password == '123456')
  {
     $_SESSION['block'] = 0;
	 echo "<h1 style='color:green;'>Welcome Back,👋👏 $username</h1>";
  }
  else
  {
     $_SESSION['block'] ++;
	 $_SESSION['last'] = time();
	 $left = $max -  $_SESSION['block'] ;
	 	header('Refresh2; url=login2.php');

    exit("<h1 style='color:red;'>Wrong Username Or Password!. $left Attempts Left To Login!!
	<br>
	Plese Check Your Credential Before Your Limit Is Reached!!</h1>");
	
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
  <input type="text" name="un" placeholder="Username" required autofocus>
  <br>
  Password :-
  <input type="password" name="pas" placeholder="Password" required>
  <br><br>
  <input type="submit" name="login" value="login">
 </form>
  
</body>
</html>