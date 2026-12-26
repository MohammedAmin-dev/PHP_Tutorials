<?php
//1st  lets change php time format default utc 3hrs back
date_default_timezone_set('Africa/Addis_Ababa');
//lets request php to giving all types of error instead of hide
error_reporting(E_ALL);
ini_set('display_errors',1);#displaying errors is now off so i get my error only in logs
ini_set('log_errors',1);#changing php setting also to record errors log 1 = on
ini_set('error_log', __DIR__ .'/errors.log');#finally lets creat afile if not exists that record allerrors
//lets check folder are created or not
$errors = [];
$success = [];
if(!is_dir('Uploads'))
{
 mkdir(__DIR__ .'/Uploads/');
}
//2nd lets creat arequest by post method
if($_SERVER['REQUEST_METHOD']=='POST')
{
   //lets count the total of uploaded files
  $total = count($_FILES['files']['name']);
  $limit = 4;#the maximum limit is 4 files per upload(in one request time)
  $max = 20; #maximum limit of files is 20 mb per file
  $folder = __DIR__ .'/Uploads/';#absolute folder setup
  $allowed = ['mp3','mp4','avi','mov'];
  $restricted = ['bat','php','js','exe'];#its not essential becuse allowed alreay not bimd them
  
  //3rd lets check maximum 4 files
  if($total >   $limit)
  {
     $errors[] = ['name'=>'','msg'=>'Your Maximum Limit is Only 4 Files!!!'];
	 //not continue bc its not in loop
  }
  else
  {   //for loop
     for($i=0; $i<$total; $i++)
	 {
	   $name = basename($_FILES['files']['name'][$i]);
	   $size = $_FILES['files']['size'][$i];
	   $tmp = $_FILES['files']['tmp_name'][$i];
	   $type = $_FILES['files']['type'][$i];
	   $error = $_FILES['files']['error'][$i];
	   $extension = strtolower(pathinfo($name,PATHINFO_EXTENSION));
	   //serverets concanitate full path(folder + filename = fullpath)
	   $server = $folder.$name;
	   
	   $size_in_mb = $size/1024/1024;
	   if($size_in_mb >  $max)
	   {
	      $errors[] = ['name'=>$name,'msg'=>'Your Maximu Limit is Only 20MB'];
		  continue;#becuse jump this exede max limit file and continue to others 
	   }
	   
	   if(!in_array($extension,$allowed))
	   {
	     $errors[] = ['name'=>$name,'msg'=>'Invalid File Type'];
		 continue;
	   }
	   //not reached to this becuse ready restricted other in allowed
	   if(in_array($extension,$restricted))
	   {
	     $errors[] = ['name'=>$name,'msg'=>'Invalid File Type'];
		 continue;
	   
	   }
	   if(file_exists($server))
	   {
	     $errors[] = ['name'=>$name,'msg'=>'This File Already Exists'];
		 continue; 
	   }
	   
	   if($error > 0)
	   {
	     $errors[] = ['name'=>$name,'msg'=>'Upload Error !! Plese Try Again Letter'];
		 continue;
	   }
	   if(!move_uploaded_file($tmp,$server))
	   {
	     $errors[] = ['name'=>$name,'msg'=>'Upload Failled!!'];
		 continue;
	   }
	   else
	   {
	    $success[] = ['name'=>$name,'type'=>$extension,'size'=>$size_in_mb];
	   }
	   
	 }
  
  }
  

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Multiple File Upload</title>
<style>
* {
box-sizing: border-box;

}
body {

    margin: 0;

    min-height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 20px;

    font-family: Georgia, serif;

    color: darkblue;

    background: rgba(2, 0, 0, .6);

}
.box {

    width: 80%;

    max-width: 400px;

    padding: clamp(20px, 5vw, 60px);

    background: white;

    border-radius: 20px;

    box-shadow: 10px 10px 20px lightblue;

}
input {

    width: 100%;

    padding: 12px;

    background: lightgray;

    border: 3px solid #ddd;

    border-radius: 13px;

    font-size: 16px;

}
input:focus {

    outline: none;

    border-color: darkblue;

}
button {

    width: 100%;

    margin-top: 25px;

    padding: 13px;

    color: white;

    background: darkblue;

    border: 0;

    border-radius: 7px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

}
button:hover {

    background: blue;

}
.success {

    color: #166534;

    background: #dcfce7;

    padding: 12px;

    border-radius: 10px;

    border-left: 5px solid green;

}
.error {

    color: #991b1b;

    background: #fee2e2;

    padding: 12px;

    border-radius: 10px;

    border-left: 5px solid red;

}
.file {

    padding: 10px;

    margin: 8px 0;

    border-radius: 8px;

    background: #f1f1f1;

}
@media (max-width: 600px) {



    body {

        padding: 10px;

    }
.box {

        padding: 20px;

        border-radius: 15px;

    }
h1 {

        font-size: 25px;

    }

}
</style>
</head>
<body>
<div class="box">
<h1>You Can Upload Multiple Files</h1>
<?php  if(!empty($success)){
foreach($success as $file){  ?>
<div class="file success">
<?php
echo htmlspecialchars($file['name'])."<br>";
echo htmlspecialchars($file['type'])."<br>";
echo htmlspecialchars($file['size'])."<br>";
?>
</div>
<?php  }}
if(!empty($errors))
{
  foreach($errors as $err)
  {?>
  
 <div class="fule error" >
 <?php
 echo htmlspecialchars($err['name'])."<br>";
 echo htmlspecialchars($err['msg'])."<br>";
 
 ?>
 </div>
  



<?php  }} ?>


<form

    action=""

    method="post"

    accept-charset="utf-8"

    enctype="multipart/form-data"
>
 Choose Your Files:<br>
 <input
    type="file"
    name="files[]"
    multiple
    accept=".mp4,.mp3,.avi,.mov"
    required
>
	<br>
<button type="submit">

        Upload Files

    </button>
	</form>
</div>
</body>
</html>