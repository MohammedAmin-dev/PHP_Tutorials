<?php
//loops loop is control stmt used to decler repeted action in the computer program
//actually in diffrent p.languge loops can classify in to 3 
//1, for loop , 2, while loop , 3, do while loop
//1, for loop with examples - mostly for loop is used to when we know condituon of repeted value or action
#basic syntax of for loop is for(intialization, condituon, decrement/increment){code to  be executed repetdly}
#increment
for($x = 1; $x <= 10; $x++){
//code executed repetdly
echo "$x. Hello World".'<br>';
}
#decrement
for($y = 5; $y >= 1; $y--){
echo "$y" .' Hey There'."<br>";
}
echo '<br>';
//use array index
$fruits = array('Apple','Banana','Mango');
$c = count($fruits);
#echo $c;3
echo '<br>';
#print_r($fruits);
for($xy = 0; $xy < $c; $xy++){
echo $fruits[$xy]." My Index Is =>".$xy ."<br>";
}
#for ahow nums
echo '<br>';
for ($i = 10; $i >= 2; $i -= 2) {
    echo $i . "<br>";
}
#for checking even and odd
//is it even
$myNumbers = [1,2,3,4,5,6,7,8,9,10];
echo gettype($myNumbers);#array
echo '<br>';
print_r($myNumbers);
echo '<br>';

for($z = 1; $z <= 10; $z++){
if($z%2 == 0){
echo "$z. Is Even Number!<br>";
}else{
continue;#jump current iteration
}
}
echo "<br<br>";
//is it odd
for($xyz = 10; $xyz >= 1; $xyz--)
{
 $result = $xyz % 2 == 1?"$xyz. Is Odd Number!":"Even";#iset it becuse ite error to set continue here is tjat error?
 echo $result."<br>";
 
}

//to craete folders
for($f = 1; $f <= 10; $f++){
if(!is_dir('my_new_folder')){
$a = rmdir("my_new_folder_$f");
 if($a){
  echo 'Folder Created Sucsessfully';

 }else{
 echo 'Error :- Folder Not Created';
 }
}else{
echo 'Folder Already Exists!';
continue;
}
}
?>