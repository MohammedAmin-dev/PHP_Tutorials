<?php
session_start();
if(isset($_POST['reset']))
{
  if(isset($_SESSION['user']))
  {
    session_regenerate_id(true);
	
   echo 'Session Id Updated!<br>
   Your New Id Is :-'.session_id() .'<br>';
	
  }
  else
  {
         echo 'You Dont Save Any Session Here!!'; 
  }
}

if(isset($_POST['save']))
{
  $session = trim($_POST['s']);
  $_SESSION['user'] = $session;
  echo 'Session Saved Sucsessfully!!<br>';
    $_SESSION['saved'] = 'Your Session Is :- '.$session .'<br>'
	.'Your Session Id is :- '.session_id();
	

}
if(isset($_POST['del']))
{
   if(isset($_SESSION['user']))
   {
     unset($_SESSION['user']);
	 session_destroy();
	 echo 'Session Deleted Sucsessfully!!<br>
	 You Can Set Again';
   }
   else
   {
     echo 'You Dont Save Any Session Here!!';
   }
}

if(isset($_SESSION['saved']))
{
  echo $_SESSION['saved'];
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sessions</title>
</head>
<body>
    <form action="" method="post" accept-charset="utf-8">
        
    
    <h1>Set Your Session Here </h1>
    <input type="text" name="s" placeholder="Enter Username " required>
    <br>
    <button type="submit" name="save">Save Session</button>
    <br><br>
    </form>
        <form action="" method="post" accept-charset="utf-8">
    <p>If You Want To Regenerate Your Session Id Plese Click here</p>
    <button type="submit" name="reset">Regenerate</button>
    <br><br>
    </form>
    
        <form action="" method="post" accept-charset="utf-8">
    
    <p>If You Want To Delete Your Sessuon Plese Click Here</p>
    <button type="submit" name="del">Delete</button>
    </form>
    
</body>
</html>

form>
    
</body>
</html>

