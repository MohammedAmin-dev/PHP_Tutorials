<?php
//Define the function by parameters
function ConnDb(
    string $host,
	string $username,
	string $password
)
{
   //creat connection(procedural + custom function )
   $conn = mysqli_connect($host,$username,$password);
   //check connection
   if(!$conn)
   {
     die('Connection Failled!!'.mysqli_connect_error());
   }
   //connected
   mysqli_set_charset($conn,'utf8mb4');
   return 'Connected Sucsessfully';
   
   //give conn back
   //return $conn;#conn is mysqli object that return true or false
}
//call function using arguments
echo $conn = ConnDb(
    '127.0.0.1',
	'root',
	'root'
);
?>

____________________________________

<?php
class Server
{
   protected mysqli $conn;
   public function __construct($host,$user,$pass)
   {
      $this -> conn = new mysqli($host,$user,$pass);
   }
   //check
   public function check()
   {
     if($this -> conn -> connect_error)
	 {
	   die($this -> conn -> connect_error);
	 }
	 else
	 {
	   return true; #1
	 }
   }
}
$db = new Server('127.0.0.1','root','root');
$check = $db -> check();
if($check == 1)
{
  echo 'Connected Sucsessfully!';
}
else
{
   die('Failled!!');
}
?>

____________________________________
<?php
class Database
{
  protected mysqli $conn;
  public function __construct(
      string $host,
	  string $user,
	  string $pass
	  )
  { 
     try
	 {
	 //sucsess code
	    $this -> conn = new mysqli($host,$user,$pass);
		$this -> conn -> set_charset('utf8mb4');
		return 'Connected!';
		
	 }
	 catch (mysqli_sql_exception $e)
	 {
	   die('Failled!!');
	 }
  }
  
  public function getConn():mysqli
  {
    return $this -> conn;
  }
  
}
$db = new Database('127.0.0.1','root','root');
$r = $conn = $db -> getConn();
print_r($r);
?>


____________________________________
<?php
try
//sucsess or true code
{
  $conn = new mysqli(
     '127.0.0.1',
	 'root',
	 'root'
 );
 echo 'Server Connected Sucsessfully!!';
}
catch (mysqli_sql_exception $e)
{
  $error = $e -> getMessage();
  echo $error;
}
?>

____________________________________
<?php
function ConnServer():mysqli#we have to set the returned data type with :-
//mysqli,string,bool,void 
{
  try
  {
    //sucsess code here
	$conn = new mysqli(
	   '127.0.0.1',
	   'root',
	   'root',
	);
	echo 'Connected Sucsessfully!!';
	return $conn;
  }
  catch (mysqli_sql_exception $e)
  {
    $error = $e -> getMessage();
	//another way
	die('Failled!!');
  }
}
//we have to call our function
$conn = ConnServer();
?>
____________________________________
<?php
class My_Server
{
   //visibilities is :- public,private,protected
   protected mysqli $conn;
   public function __construct(
     string $host,
     string $user,
     string $pass
	 )
	 {
	   try
	    {
		  $this -> conn = new mysqli($host,$user,$pass);
		  $this -> conn -> set_charset('utf8mb4');
		  $this -> conn -> select_db('Dessei_General_Hospital');
		 // echo 'Connected Sucsessfully';
		}
		  catch (mysqli_sql_exception $e)
		  {
		    die('Failled!!');
		  }
	 }
	 public function getConn():mysqli
	 {
	   return $this -> conn;
	 }
}
$dsn = new My_Server('127.0.0.1','root','root');
$conn =  $dsn ->getConn();
$sql = 'show tables in Dessei_General_Hospital';
$info = $conn -> query($sql);
while($db = $info -> fetch_assoc())
{
  echo $db['Tables_in_Dessei_General_Hospital'];
  //print_r($db);
  echo '<br>';
}

?>

<?php

class Database {

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "school";

    public $conn;

    public function __construct() {

        try {

            $this->conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            if ($this->conn->connect_error) {
                throw new Exception(
                    $this->conn->connect_error
                );
            }

            $this->conn->set_charset("utf8mb4");

        } catch (Exception $e) {

            error_log($e->getMessage());

            die("Database connection failed.");

        }

    }

}

$db = new Database();

$conn = $db->conn;

?>