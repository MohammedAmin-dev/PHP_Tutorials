<?php
$B = "<br><br>";
//functions advanced
//function means its aprogram that work on our command function can classify in to 2 
//1, Custom Function we can defined and call it so we use parameter bot argument
function add($x,$y){
return $x+$y;
}
//call diffrence bn return and echo 
echo add(10,4);#14
echo "<br>";
//2, built in php functuons or re-defined function we just call it not define so we use arguments
$str = 'abebeandkebede';
echo strlen($str);
echo $B;
//ther are 3types of parameters in custom class function
//1, two required  parameter
function subtract($a,$b)
{
echo $a - $b;
}
subtract(10,5);
echo $B;
//2,default parameter
function hello($name = 'Aminu'){
echo "Hello $name";
}
hello();
echo $B;
//3,typed parameters teach me .ore avout type dexlararuin with strict and with returned value 
function showAge(int $age):int{
return " $age";
}
echo showAge(21);
echo $B;
//return bool function
function isPassed(int $score):bool{
 if($score >= 50){
 return true;
 }else{
 return false;//diffrence bn 1 true false and 0
 }
}
echo isPassed(40);
echo $B;
//Local Global Static in functuons
//Local
function showName(){
$name = 'Mohammedamin Ahmed';
return $name;
}
//$name = 'abebe';we can creat agin its working
echo showName();
echo $B;#its my system for short way to set brbrb
//globlal
$name = 'Mohammed';
function sayName(){
global $name;
return $name;
}
echo sayName();
echo $B;

$NAME = 'Mohammed Amin';
function helloName():string{
return "Hello, My Name Is".' '. $GLOBALS['NAME'];
}
echo helloName();
echo $B;
//Pass By Value and Pass By Tefrence
//Pass By Value
function change($number){
$number = 100;
}
$a = 10;
echo change($a);
echo $a;
echo $B;
//Pass By Reference
function Change1(&$num)//whay function naes are sensitive evennit cahnge eror to use Change
{
$num = 1000;
}
$x = 1;
Change1($x);
echo $x;
echo $B;
//Anonymous and arrow functions
//anonymous means functuins that dont has name
$my = function($myname){
return "Hello $myname";
};
echo $my('mame');
echo $B;
//arrow functuon means short syntax of function
$My = fn($Myname) => "Hello $Myname";
echo $My('aminu');#what is fn here
echo $B;


?>