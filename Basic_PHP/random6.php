<?php
//2, While loop - means repete the program while condition is true
#its mostly used to when we get unknown condituon like retrive data from database
//syntax of while loop while(condition){executed}
$conn = mysqli_connect('127.0.0.1','root','root');
if(!$conn){
die('An Error Occured :-'.mysqli_error);
}
#echo 'Connected!';
$a = $conn -> query('show databases');#morw many ways by procedural , oip and prepared stsmt to get selext and insert queryes and how i hadle them deepky by fetch assoc row arrays all num rows .....
if($a -> num_rows > 0)
{
while($b = $a -> fetch_all()){

//echo $b[$l]."<br>";

echo '<pre>';
var_dump($b);
echo '</pre>';
}
}else{
echo 'No Database Found';
}
#var_dump($a);
echo '<br<br<br>';
$i = 1;
while($i <= 10){
//code to be executed here
echo "$i. "."Hey Iam Programmer!"."<br><br>";
$i++;
}
echo '<br<br<br>';
//for array index
$myFreinds = ["Abebe","Kebede","Sara","Halima"];
#echo count($myFreinds);3
#var_dump($myFreinds);
$x = 0;
while($x < count($myFreinds)){
echo "Array :-".$myFreinds[$x]." And My Index Is =>".$x."<br><br>";

$x++;#increment if not set this tje loop will be infinite or uninfinity
}
echo '<br<br<br>';
//run mumbers
$y = 1;
$total = 0;
while($y <= 100){
#echo $total += $y."<br>";
$y++;
}
?>