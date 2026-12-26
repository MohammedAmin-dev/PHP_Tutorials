<?php
$conn = new mysqli('127.0.0.1','root','root','File Project');
if($conn ->connect_error){
die($conn ->connect_error);
}
?>