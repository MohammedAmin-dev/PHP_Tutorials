<?php
function hello($name){
 if($name === ''){
   echo 'Name Is Required';
   return;//if is if true the other if never checked
 }
 if(strlen($name) < 2){
  echo 'Invalid Name';
  return;
 }
 if(!is_string($name)){
 echo 'Invalid Name';
 return;
 }
 if(!ctype_alpha($name)){
  echo 'Invalid Name';
  return;
 }
 echo 'Welcome Back '.$name;
}

//call
hello('Abel');
echo '<br>';
function hey($name){
 if($name === ''){
  echo 'Required';
 }
 else{{
  echo 'Invalid';
 }
}
}
hey('');
echo '<br>';
$num = 0;
if($num < 0){
 echo 'Negetive';
}elseif($num > 0){
 echo 'Positive';
}else{
 echo 0;

}
echo '<br>';
//Nested
$loggedIn = true;
$autorized = true;
$role = 'user';
if($loggedIn){
  if($autorized){
    if($role == 'admin'){
	  echo 'Welcome Back Admin';
	}else{
	  echo 'Welcome Back User';
	}
  }
}else{
 echo 'Plese Login';

}
echo '<br>';
//switch
$day = 4;
 switch($day):
 case 1:
 echo 'Monday';
 break;//is like return if it works never work others
 case 2:
 echo 'Tuesday';
 break;
 case 3:
 echo 'Wednesday';
 break;
 default:
 echo 'Unknown';
 endswitch;//short if else wndif,endswitch,endfor,endforeach...
 
 echo '<br>';
 //match
 $match  = match($day){
 1 => 'January',
 2 => 'Feburary',
 3 => 'March',
 4 => 'April',
 5 => 'May',
 default => 'Unknown'
 };
 echo $match;
 echo '<br>';
 //errro handling
 try{
 throw new Error('error');
 }catch(Error $e){
 //print_r($e);
 echo $e -> getMessage();
 }
 echo '<br>';
 //or
 
 try{
  $x = 20 % 0;
 }catch(Throwable $error){
  echo $error -> getMessage();
 }finally{
  echo $x;
 }
 
 //many catches
 try {

    // Code that may throw different errors

} catch (DomainException $error) {

    echo "Domain problem: " . $error->getMessage();

} catch (TypeError $error) {

    echo "Type problem: " . $error->getMessage();

} catch (Throwable $error) {

    echo "Other problem: " . $error->getMessage();

}
//connection
try{
$conn = new mysqli('127.0.0.1','root','root');
echo 'Connected';

}catch(mysqli_sql_exception $error){
 echo $error -> getMessage();
 
}

//exit
$a = true;
if($a == true){
exit('Exit Working');
}
if(true){
die('Die Working');
}
?>