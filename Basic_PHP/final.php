<?php
//varible is container or name thst used to hold or store diffrent values by $ key words like $,const and define()
$languge = 'PHP';
const Languge = 'PHP';
define("lang","PHP");
const B = "<br><br>";
echo $languge;
echo B;
echo Languge;
echo B;
echo lang;
echo B;
//Identifier is name used to dclere program by variables
//there are diffrent type of identifier
//Variable Identifier $name = '
//function identifier function hello()
//class identifier class new{}
//constant identifier const name ..
//declaration introduce var name , initialization giving the first value, assignment giving value to variable, re assignment replacing the existing value , mutation changing data or value inside amutable value
#direct assignment
$myname = 'Mohammed';
$myname = 'Aminu';
echo $myname;
echo B;
#arthimetric mutation
$fixedPrice = 1000;
$fixedPrice = $fixedPrice + 100;
echo "The Price Is ". $fixedPrice;
echo B;
$price = 10;
//$price += 5;#15 price = price + 5
$price -= 5;#5 price = price - 5;
echo $price;
echo B;
#string cocatination mutation
$m1 = 'Hello';
$m2 = "World";
$m1  .= $m2;#HelloWorld
echo $m1;
echo B;
#array mutation
$fruits = [
   "Apple",
   "Banana",
   "Mango"
];
$fruits[1] = "Avocado";//modify or mutation
$fruits[3] = 'Strowbery';//add
unset($fruits[0]);//delete
print_r($fruits);
echo B;
#object mutation
class Stud {
public $name;
public $age;
  public function __construct($name,$age){
  $this -> name = $name;
  $this -> age = $age;
  
  }
  
  public function hey():string{
  return "My Name Is ".$this -> name. "  and Iam ".$this -> age ." Years  Old";
  }
}
$stud1 = new Stud("Mohammed",22);
echo $stud1 -> hey();
echo B;
 $stud1 -> name = 'Kedir Mohammed';//object mutation

echo B;
var_dump( $stud1);
echo B;
#Datattypes
$age = 22;
function getTypeOf($value){
$type = gettype($value);
return $type;
}
echo getTypeOf($age);#integer
echo B;
echo getTypeOf('abebe');//string
echo B;
echo getTypeOf(0.01);//double
echo B;
echo getTypeOf(99.50);//double
echo B;
echo getTypeOf(true);//boolean
echo B;
echo getTypeOf([1,2,3]);//array
echo B;
echo getTypeOf(null);//NULL
echo B;
$value = 1;
if(filter_var($value,FILTER_VALIDATE_INT) !==  false){
echo $value . " Is Integer✅".B;
}
elseif(filter_var($value,FILTER_VALIDATE_INT) === false){
echo $value ." Is Not Integer❌".B;
}else {
echo $value . " I Cant Recognize It".B;
}
//const is anamed varible and cannot reasigned
//define() is built in function uaed to creat constants through php funcions define("constant",value)
define("My_Name"," Teacher Mohammedamin Ahmed");
echo My_Name.B;
//return types in php
#str
function Hello( string $name):string{
return "Hello ".$name.B;
}
echo Hello("Aminu");
echo B;
#int
function showMyAge(int $age):int{
return $age;
}
echo showMyAge(22);
echo B;
#bool
function isPassed(int $score):bool{
 if($score >= 50 ){
 return 1;
 }else{
 return false;
 }
}
echo isPassed(40);
#Anonymous function
$Hey = function(string $name){
echo "Hey $name";
};
$Hey('Mame');
echo B;
#arrow function
$showMyage = fn( $myage) => 'Iam '.$myage. ' Years Old';
echo $showMyage(10);
echo B;
# ternary operator
$checkAge = fn($age) => $age > 18 ? 'Old':'Minor';
echo $checkAge(10);
$username = 'abebe';
echo B;
$login = ($username == 'abebe')?'Welcome Back Abebe':'Error!';
echo $login;
echo B;
//loops


for ($f = 1; $f <= 10; $f++) {

    $folderName = "my_new_folder_" . $f;

    if (!is_dir($folderName)) {
        echo $folderName . " already deleted<br>";
        continue;
    }

    if (rmdir($folderName)) {
        echo $folderName . " deleted successfully<br>";
    } else {
        echo "Could not create " . $folderName . "<br>";
    }
}

echo B;

$i = 1;
$total = 0;

while ($i <= 100) {
    $total += $i;
    $i++;
}

echo $total; // 5050
echo B;
#error handling

try {

    $number = 10;
    $result = $number / 2;

    echo $result;

} catch (Throwable $error) {

    error_log($error->getMessage());

    echo "Something went wrong.";

} finally {

    echo "Execution finished.";

}


?>

