<?php
session_start();
$timeout = 5;
if(isset($_SESSION['last_activity']))
{
  $inactive = time() - $_SESSION['last_activity'];
  if($inactive > $timeout)
  {
    session_unset();
	session_destroy();
	echo 'Session Was Expired ! <br>
	You Were Inactive For '.$inactive .' Seconds';
	exit();
  }
  echo 'You Were Inactive For '.$inactive .' Seconds <br>
  But Your Session Is Active';
  }
  else
  {
  
  echo 'This Is Your First Request';
  }
  $_SESSION['last_activity'] = time();

?>