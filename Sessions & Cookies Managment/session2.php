<?php
session_start();
if(isset($_POST['save']))
{
  $id = trim(htmlspecialchars($_POST['id']));
  if(!empty($id))
  {
    if(ctype_digit($id))
	{
	  if(filter_var($id,FILTER_VALIDATE_INT))
	  {
	    $_SESSION['user_id'] = $id;
	  }
	  else
	  {
	    echo 'Plese Enter Avalid Id!!';
	  }
	}
	else
	{
	  echo 'Invalid Id';
	}
  }
  else
  {
    echo 'Id Is Required!!';
  }
  
}

//delete or unset session
if(isset($_POST['delete']))
{
  unset($_SESSION['user_id']);
  session_destroy();
  exit('Your Session is Deleted Sucsessfully <br>');
}

//displaying the session we can display on othe page becuse session set in the server not abrowser
if(isset($_SESSION['user_id']))
{
  session_regenerate_id(true);
  $user_id = $_SESSION['user_id'];
  echo 'Your id is :- ' .htmlspecialchars($user_id);
}
else
{
  echo 'You Dont Have Any Session Yet!!';
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Session</title>
</head>
<body>
  <form action="" method="POST" accept-charset="utf-8">
    
  
  <h1>You Can Set Your Session Id Here</h1>
  <input type="number" name="id" placeholder="Plese Enter Your Id" required>
  <br><br>
  <button type="submit" name="save">Save</button>
  <br>
      </form>
	  <form method='post'>
    <button type="submit" name="delete">Delete Session</button>
    </form>
</body>
</html>