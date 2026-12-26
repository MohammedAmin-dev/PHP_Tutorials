<?php
session_start();

$limit = 3; # seconds that when inactive more than this user can logout automatically when refresh browser!
//first lets check this page is logged in user or other user try to open?
if(!isset($_SESSION['user']) && !isset($_COOKIE['user']))
{

  header('location:one.php');
  exit();
}
//second if browser regresh and last activitu detected 
//calculate my limit and user inactivity duration seconds
if(isset($_SESSION['last_activity']))
{
  $inactive = time() - $_SESSION['last_activity'];

//lets calculate
if($inactive > $limit)
{
  header('Refresh:3; url=three.php');
  exit("<h1 style='color : red;'>Loging Out Becuse You Are Inactive For $inactive  Seconds</h1>");
}
}
//if not found last activity user login for 1st time so set last activitu this current time
$_SESSION['last_activity'] = time();





$username = $_SESSION['user'];

echo "<h1> Welcome Back, 👏👏 $username</h1>";
echo '<br><br>';
echo '<a href="three.php">Logout</a>';



?>