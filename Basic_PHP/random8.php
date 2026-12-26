<?php
//nested loops
$studs = [
['Mohammed','Amin'],
['Ahmed','Seid']
];
foreach($studs as $stud){
  foreach($stud as $student){
  echo $student."<br>";
  
  }
}
echo '<br><br><br>';
for($x = 1; $x <= 10; $x++){
if($x === 5){
break;
}
echo $x ."<br>";//1,2,3,4,
}

echo "<br><br>";
//continue jump current retentation
for($y = 1; $y <= 10; $y++){
if($y === 5){
continue;
}
echo $y."<br><br>";
}
echo "<br><br>";
//so we can get evenn numbers only its frommy mimd olese eteach me more usefull examples likes this
for($xy = 1; $xy <= 10; $xy++){
if($xy % 2 === 0)
{
echo $xy."<br>";
}else{
continue;
}
}
echo "<br><br>";
//odd numbers
for($yx = 1; $yx <= 10; $yx++){
if($yx % 2 === 1){
echo $yx."<br>";
}else{
continue;
}
}
?>