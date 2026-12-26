<?php
if($_SERVER['REQUEST_METHOD']=='POST')
{
  $username = trim(htmlspecialchars($_POST['un']));
  $password = htmlspecialchars($_POST['pass']);
  if(!empty($username) && !empty($password))
  {
    if(ctype_alpha($username))
	{
	  if(strlen($password) >=8)
	  {
	    setcookie('username',$username,time()+5);
		print 'Cookie Is Save Sucsessfully In Your Browser! <br>';
	  }
	  else
	  {
	    echo 'Password Must Be Atleast 8 Characters!!';
	  }
	}
	else
	{
	  echo 'Invalid Username!!';
	}
  }
  else
  {
    echo 'All Fields are Required!!';
  }
}
//displaying cookies
if(isset($_COOKIE['username']))

{
  echo 'Your Cookie Is :- '.htmlspecialchars($_COOKIE['username']);
}
else
{
  echo 'Could not Get Or Recognize Your Cookie!!<br> ';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Sessuon & Cookie Managment</title>
</head>
<body>
  <form action="" method="post" accept-charset="utf-8">
    

  <h1>Cookies</h1>
  <input type="text" name="un" placeholder="Username"  required>
  <br>
  <input type="password" name="pass" placeholder="Password"  required>
  <br><br>
  <button type="submit">Login</button>
    </form>
  
</body>
</html>