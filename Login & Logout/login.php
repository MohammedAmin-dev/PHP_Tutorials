<?php
session_start();
include "connection.php";
if(isset($_POST['login']))
{
 $id = $_POST['id'];
 $name = $_POST['name'];
 if(!empty($id) && !empty($name))
 {
  $sql = "select * from students where stud_id='$id' and name like '%$name%'";
  $result = $conn -> query($sql);
  //var_dump($result);
  if($result -> num_rows > 0)
  {
    $row = $result -> fetch_assoc();
	$_SESSION['id'] = $row['stud_id'];
	header('location: home.php');
	exit();
  }else{
  echo 'Invalid Login❌';
  
  }
 }else{
 echo 'All Fields Are Required';
 
 }
}
?>