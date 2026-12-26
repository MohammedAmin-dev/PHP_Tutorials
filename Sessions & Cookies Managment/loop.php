<?php
for($i=0; $i<=1000; $i++)
{
  $r = rmdir("Dir$i");
  
}
if($r)
echo 'Sucsessfully Deleted!!';
else
die();
?>