<?php
//Database connections

$config = require 'database.php';
$conn = new mysqli(
$config['host'],
$config['username'],
$config['password']
);
if($conn -> connect_error){
error_log($conn -> connect_error);
exit('Connection Error');
}
echo 'Conncted Sucsessfully';

?>