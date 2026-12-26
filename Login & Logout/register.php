<?php
require_once "connection.php";
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
  if(isset($_POST['reg']))
  {
    $name = $_POST['name']??'';
	$department = $_POST['department']??'';
	$year = $_POST['year'];
	if(!empty($name) && !empty($department) && !empty($year))
	{
	  $sql = "insert into students(name,department,year)
	  values('$name','$department','$year')";
	  
	 $result = $conn -> query($sql);
	 if($result){
	 echo "<h1>Registration Form Sucsessfully Submitted✅</h1>";
	 }else{
	 die($conn -> error);
	 }
	}else{
	echo 'All Fields Are Required!';
	}
 }
}
?>