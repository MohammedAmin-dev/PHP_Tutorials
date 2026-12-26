<?php
//do while loop its rare many developers bot use mostly
#this loop body can work or can repaeat oce even if condituon is false
#basic syntax of do..while loop is do{code to ne repeted, inc/dec}while(condituon)
$x = 1;
do{
echo $x. '. Hello My Name Is Mohammedamin Ahmed'."<br><br>";
$x++;
}while($x <= 10);
//remeber do while repet once 
$y = 10;
do{
echo $y."<br>";#10 bexuse di while works once even condition is false
}while($y < 5);
//its usefull for attempt yrackung example :-
$attempt = 0;
do{
$attempt++;
echo 'Attempt :- '.$attempt."<br>";
}while($attempt < 3);
echo "<br><br><hr>";#to sextionnby horizontal line
//for each - uswfull for acsess array value and key pairs
#basic syntax foreach($array as $value()){code here}
#syntax 2 , foreach($array as $key => $value){cod ehere...}
$fruits = ['Apple','Banana','Mango'];
#syntax one(1) indexed array
foreach($fruits as $f){
echo 'I Like '.$f."<br>";
}
#syntax 2  associative array
$user = array(
'id' => 10001,
'username' => 'aminu',
'email' => 'aminu@example.com',
'password' => '********',
'role' => 'admin'
);
#print_r($user)
echo "<br><br>";
foreach($user as $myKey => $myValue){
echo $myKey .' : '.$myValue."<br>";
}
echo "<br><br>";
#or
$info = [
'name' => 'Mohammedamun Ahmed',
'age' => 22,
'department' => 'IT',
'role' => 'Inustructor'
];
foreach($info as $k => $v)# what are those k and v
{
echo $k ." => ".$v."<br>";
}
echo "<br><hr>";
//multi dimesuonal array
$studs = [
['name' => 'Abel', 'age' => 20],
['name' => 'Sara', 'age' => 19]
];
$s = $studs[0]['name'] = 'Abebe';
$studs[1]['department'] = 'IT';#add
#print_r($studs)
foreach($studs as $stud){
echo "Name :- ".$stud['name'] . ' & '." Age :- ".$stud['age']."<br>";
}
?>