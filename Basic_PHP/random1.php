<?php
//mutation
#direct re assignment
$a = 10;
$a = 1;
echo $a;
echo '<br>';
//Arthimetric Mutation
$ab = 100;#100
$ab -= 10;#90
echo $ab;#90
echo '<br>';
//string mutation through cocatenation
$fname = 'Mohammed';
$lname = 'Amin'.'Ahmed';
$name = $fname .' '. $lname;
print($name.'<br>');
$m = 'hello';
$m .= 'php';
echo $m;#hellophp
//best syntax cases
//camelCase
$myName = 'aminu';
//snake_case
$my_name = 'aminu';
//all caps (mostly for constants)
$MYNAME = 'aminu';
echo '<br>';
//$,var , const , define
#$ variable marker or key we can re assign or changine value
$age = 21;
$age = 19;
echo $age;#19 you can change it
echo '<br>';

//const u cannnot change it use mostly caps but not madatory
const MYNAME = 'Mohammed amin Ahmed';
echo MYNAME;
echo '<br>';
//define() create constant by function
#define('constant','value')
define('myAge',21);
echo myAge;
echo '<br>';
//vars local , global , static
$name = 'aminu';#local
function hello()
{
 #global $name;//global var
 return 'Hello '.$GLOBALS['name'];//with $GLOBALS['']
}
echo hello();
echo '<br>';
//static
function coun(){
 static $c = 0;
$c++;
echo $c.'<br>';
}
coun();
coun();
echo '<br>';
#define('age',10);
if(defined('age'))
{
 echo 'Age Is Defined';
}else{
echo 'Not Defined!';
}
echo '<br>';
//type declaration
//declare(strict_types = 1);it must bevery first stmt in the script
//all scalar type sdeclaration to be work with strict
function showAge(int $age):string{
return 'Your Age Is ' .$age . ' Years Old!';
}
echo showAge(20);
echo '<br>';
//anonymous function
$greet = function($name)
{
 echo 'Hello '. $name;
};
 $greet('abebe');
 echo '<br>';
 //arrow functions
 $double = fn($n) => $n*2;
 echo $double(2);
 echo '<br>';
 //tenary operator short if else
 #syntax is condition ? value_if_true : value_if_false;
 $dep = 'it';
 $ternary = $dep === '.it'?'Department is IT':'Anothet Department';
 echo "<meta name='viewport' content='width=device-width,initial-scale=1'>";
 echo $ternary;
 $name = '';
 if(isset($_POST['s'])|| isset($name))
 {
   $Name = $_POST['users'];
   var_dump( $Name);#array(1) { [0]=> string(5) "abebe" }
 
 echo '<br>';
 echo '<form method="post">';
 foreach($Name as $ame){
 echo "<input name='users[]' value=<?= $ame ;?>>";
}
 echo '<button name="s">Save</button>';
 echo '<form>';
 }
 echo '<br><br>';
 //multi dimensional array
 $users = [
    [
        "name" => "Aminu",
        "age" => 20
    ],
    [
        "name" => "Abel",
        "age" => 21
    ]
];

echo $users[0]["name"]; // Aminu
echo $users[1]["age"];  // 21
echo '<br><br>';
//hoisting
//function its working
add(1,2);//correct
function add($n1,$n2){
echo 'Result '.$n1+$n2;
}
echo '<br><br>';
#echo $add;//undifined var
$add = 3;



//declarations
//1,variable declaratuon
$newVar = 'Iam Bariable Declaration';
//2,constant declarations
const SITE = 'This Is Constant Declaration';
//3,define("constant","value") is built innused to creat constant
define("newCinstant","Iam Mew Constant Delaerd By Define");
//4,function declaration
function mewFunc(){

//code here...
}
?>

?>

