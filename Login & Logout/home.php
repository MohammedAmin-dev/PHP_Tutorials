<?php
session_start();
include "connection.php";
if(isset($_SESSION['id']))
{
 
$id = $_SESSION['id'];
echo "<h1>Welcome Back👋,</h1>";
$sql = "select * from students where stud_id='$id'";
$result = $conn -> query($sql);
if($result -> num_rows > 0)
{
 $row = $result -> fetch_assoc();
 $name = $row['name'];
 $department = $row['department'];
 $year = $row['year'];
 $reg_date = $row['reg_date'];
 if($id === $row['stud_id'])
 {

echo "<h2>Id :". $_SESSION['id']."</h2>";
echo "<h2> Name :-". $name."</h2>";
echo "<h2>Department :-". $department."</h2>";
}else{
header('location: logout.php');
exit();
}
}
echo "<a href='logout.php'>Log Out</a>";
}else
{

header('location:index.html');
exit('Plese Login');
}
?>it('Plese Login');
}
?>