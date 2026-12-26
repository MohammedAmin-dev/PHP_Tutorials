<?php
$a = filter_var(0,FILTER_VALIDATE_INT);
 if($a !== false)
 {
  echo 'True';
 }elseif($a == false || $a == 0){
 echo 'False';
 }else{
 echo 'Nothing Happend!';
 }
?>
?>
<?php
//declare(strict_types = 1);
$x = (string)10;
//echo gettype($x);string becuse of type casting
//union return type
function validateInput(string $comment,string $reciver):string|bool{
 if(!is_string($comment) && !is_string($reciver)){
   return 'Invalid Inputs';
 }
  if(strlen($comment) < 3){
  return 'Your Comment It Doesnot Make Sense!';
  }
  if($reciver === ''){
   return 'Plese Select A Reciver';
  }
  return true;
//in_array(search_value, array, strict);

}
$comment = '';
$reciver = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['send'])){
  $comment = $_POST['comment'] ?? $_GET['comment'] ?? '';
  $reciver = $_POST['reciver'] ?? $_GET['reciver'] ?? '';
   if(!empty($comment) && $comment !== ''){
    $check = validateInput($comment,$reciver);
	 if($check === true){
     echo htmlspecialchars((string)$comment,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'<br><br>';//type casting
	 echo 'Your Comment Is Submitted Sucsessfully By'.$_SERVER['REQUEST_METHOD'].'Method '.'From You To '.$reciver.
	 
	 '<br><br>';
   
   }else{
    echo $check;
   }
   
   }else{
    echo 'Comment Is Required!';
   }
}else{

 echo 'Not Submitted Yet';
}
echo $_SERVER['REQUEST_METHOD'].'<br>';
//returned type str
function getName(string $name):string{
 return "Hello {$name}";
}
//int
function getAge(int $age):int{
  return $age;
}
//bool
function isLoggedIn():bool{
 return true;
}

//union types
function unionTypes():bool|string|float{
 return "Hello ";
}

//statments
//1,if,else if,else
if(1 == true){
echo '1st True Is Working';
}else if(1 == false){
 echo '2nd True Id Working';
}

else{
 echo 'False';
}

//2,switch()
$y = 10%2;
switch($y):
case 0:
return 'Even';
case 1:
return 'Odd';//bi break bc already case is stop by return
default:
return "Unknown";
endswitch;

//3,match()
$res = match(1){
  1 => 'One',
  2 => 'Two',
  3 =>'Three',
  default => 'Unknown'
};
//or
$day = 1;
$d = match($day){
1,2,3,4,5 =>'Go to School',
6,7 => 'Weekend',
default => 'Invalid Day'
}
?>
<html>
   <head>
      <meta name="viewport" content="width=device-width,
	  initial-scale=1.0">
   </head>
      <body>
	     <h1>Comment Section</h1>
		   <form method="" action="<?= $_SERVER['PHP_SELF'] ;  ?>" id="frm">
		 <textarea id="comment" name="comment" id="cmnt" placeholder="Leave Your Comment Here..." cols="30" rows="5" value="<?= $comment;  ?>"></textarea>
		 <br>
		 <select name="reciver">
		 <option value="" <?=  $reciver !== '' ? 'selected':''?>>Choose a Reciver</option>
		 <option value="Director" <?=  $reciver !== '' ? 'selected':''?>>Director</option>
		 <option value="Mayor" <?=  $reciver !== '' ? 'selected':''?>>Mayor</option>
		 <option value="Teacher" <?=  $reciver !== '' ? 'selected':''?>>Teacher</option>
		 </select>
		 <br><br>
		 <button type="submit" id="send" name="send" >Send</button>
		 </form>
		 <script>
		   const frm = document.getElementById('frm');
		   const comment = document.getElementById('cmnt');
		   const btn = document.getElementById('send');
		   frm.addEventeListener('submit',function(e){
		     alert('hello');
			 console.log('submitted');
		   });
		 </script>
	  </body>
</html>

