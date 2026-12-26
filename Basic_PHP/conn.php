<?php
$config = require "database.php";
var_dump($config);
echo '<br>';
try{
$conn = mysqli_connect(
 $config['host'],
 $config['username'],
 $config['password']
);
echo 'Connected!';
}catch(mysqli_sql_exception $error){
error_log($error -> getMessage());
exit("Database Connection Failled");
}
?>