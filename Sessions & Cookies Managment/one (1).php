<?php
session_start();
$username = 'aminu';
$password = '1234';
if(isset($_POST['login']))
{
  $user = trim(htmlspecialchars($_POST['un']));
  $pass = $_POST['pas'];
  if($user == $username && $pass == $password)
  {
    session_regenerate_id(true);# its default false , true means delete old session id and set new one
	setcookie('user',$user,time()+10);
	$_SESSION['user'] = $user;
	header('location:two.php');
	exit();
  }
  else
  {
    echo 'Invalid Username Or Password!!';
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
  <h1>Sign In</h1>
  <form action="" method="post" accept-charset="utf-8">
    
 Username :-
  <input type="text" name="un" placeholder="Username " required>
  <br>
  Password :-
  <input type="password" name="pas" placeholder="Password" required/>
  <br><br>
  <button type="submit" name='login'>Login</button>
  
   </form>
  
</body>
</html>