<?php
class Server
{
  private $conn;
  private $password;
  
  public function __construct($host,$user,$pass)
  {
      $this -> password = $pass;
	  $this -> conn = new mysqli($host,$user,$pass);
	  
	  //check connection
	  if($this -> conn -> connect_error)
	  {
	     die($this -> conn -> connect_error);
	  }
	  $this -> conn -> set_charset('utf8mb4');
	  
  }
  
   public function getConntoServer()
   {
      return $this -> conn;
   }
}
$db = new Server('127.0.0.1','root','root');
$conn = $db -> getConntoServer();
//echo 'Server Is Working On Port 80...';
$sql = "select * from mysql.user";
$data = $conn -> query($sql);
$array = $data -> fetch_assoc();
$t = array_keys($array);
echo '<pre>';
echo $t[0] .'<br>';
echo $t[1] .'<br>';
echo $t[2] .'<br>';
 echo '</pre>';
/*while($user = $data -> fetch_assoc())
{
    echo "
	<pre>";
   var_dump($user) ;
   echo "</pre>
   ";
}
*/