<?php
$config = require_once "config.php";
//var_dump($config);
try
{
 //sucsess
 $conn = new mysqli(
 $config["host"],
 $config["username"],
 $config["password"]
 );
 //var_dump($conn);
 //echo 'Connected!';
 $conn -> select_db("School");
 //$conn -> set_charset("utf-8mb4");
}catch(mysqli_sql_exception $error){
//error
die($error -> getMessage());
//var_dump($error);
}
