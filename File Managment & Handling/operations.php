<?php
$error = [];
$success = [];
if(!is_dir(__DIR__.'/Uploads/'))
{
  mkdir(__DIR__.'/Uploads/');
}
if(isset($_POST['upload']))
{
  $file = $_FILES['file'];
  $name = $_FILES['file']['name'];
  $size =  $_FILES['file']['size'];
  $type =  $_FILES['file']['type'];
  $tmp =  $_FILES['file']['tmp_name'];
  $errors =  $_FILES['file']['error'];
  $ext = strtolower(pathinfo($name,PATHINFO_EXTENSION));
  $allowed = ['jpg','png','webp','mp4'];
  $limit = 3; #3mb allowed
  $mb = $size/1024/1024;
  $folder = __DIR__.'/Uploads/'.$name;
  
  
  
  if($errors == 0)
  { 
     if($mb < $limit)
	 {
	   if(!file_exists($folder))
	   {
	    if(in_array($ext,$allowed))
		{
		   if(move_uploaded_file($tmp,$folder))
		   {
		     $success = ['success'=>'File Uploaded Sucsessfully','name'=>$name,'size'=>$mb,'type'=>$ext];
		   }
		   else
		   {
		         $error = ['err'=>'Upload Error','name'=>$name];
		   }
		}
		else
		{
		      $error = ['err'=>'This File Type is Not Allowed!','name'=>$name];
		}
	 }
	 else
	 {
	      $error = ['err'=>'This File is Already Exists!!','name'=>$name];
	 }
	 }
	 else
	 {
	   	 $error = ['err'=>'Your Uoad Limit is Only 3 MB','name'=>$name]; 
	 }
  }
  else
  {
    $error = ['err'=>'Upload Error','name'=>$name];
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Upload Page</title>
  <style>
  body{
    color:darkblue;
    font-family: Georgia;
    font-size: large;
    font-weight: bold;
  }
  .error
  {
    color : red;
	font-weight :bold;
  }
  .success
  {
    color : green;
	font-weight : bold;
  }
  
    
  </style>
</head>
<body>
<?php  if(!empty($error)){  ?>
<div class="error">
<?php
echo $error['err']."<br>";
echo $error['name']."<br>";
}   ?>
</div>
<?php if(!empty($success)){ ?>
<div class="success">

<?php 
echo $success['success']."<br>";
echo 'File Name :-'.$success['name']."<br>";
echo 'File Size :-'. $success['size']."<br>";
echo 'File Type :-'. $success['type']."<br>";

}  ?>
</div>
  <div class="box">
    <form action="" method="post" accept-charset="utf-8" enctype="multipart/form-data">
      <h1>Upload Asingle File</h1>
      <input type="file" name="file" required>
      <br><br>
      <button type="submit" name='upload'>Upload</button>
	  <br><br>
	  <a href='dir.php'>View Uploaded Files</a>
      
    </form>
    
  </div>
  
</body>
</html>