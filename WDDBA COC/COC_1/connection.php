<?php
// =====================================================================
// connection.php - ONE place that opens the database connection.
// Every page does include_once 'connection.php' and then uses $conn.
// ማስታወሻ: ይህ ፋይል ለሁሉም ገጾች የ database ግንኙነትን በአንድ ቦታ ይከፍታል።
// Legend: [NOTE] = explanation | [OPEN ..] = still on your carry-forward list (hint only) | [THINK] = question for you
// =====================================================================
// [NOTE] Default timezone for date()/strtotime(). Without it PHP uses UTC (3 hours behind Ethiopia).
date_default_timezone_set('Africa/Addis_Ababa');
// [NOTE] E_ALL = report every kind of problem (notice, warning, deprecated, fatal).
error_reporting(E_ALL);
// [NOTE] display_errors=1 prints errors on the page: fine while developing, but on a live site it
//        leaks file paths. ini_set() only affects errors raised AFTER this line runs - a parse
//        error (syntax mistake) is found before any line runs, so this line cannot hide it.
ini_set('display_errors',1);
// [NOTE] log_errors=1 + error_log = also write every error into a file the visitor never sees.
// [OPEN E14] This log lives inside the web folder. Who could open it by typing its URL?
//            Should it travel inside your submission zip?
ini_set('log_errors',1);
ini_set('error_log',__DIR__.'/error.log');
// [NOTE] A class is a blueprint. `new Database(...)` (near the bottom) builds one real object from it.
class Database
{
  // [NOTE] Visibility: private = only this class | protected = this class + child classes |
  //        public = anywhere. $conn is public so the outside code can receive it through getConn().
  protected $server;
  private $username;
  private $password;
  public $conn;
  
  // [NOTE] __construct runs automatically on `new Database(...)`.
  //        `string $host` is a type declaration: this parameter is expected to be a string.
  public function __construct(
  string $host,
  string $user,
  string $pass) 
   {
     $this -> server = $host;
	 $this -> username = $user;
	 $this -> password = $pass;
	 // [NOTE] new mysqli(host, user, pass) opens the connection. No 4th argument = no database chosen
	 //        yet (check() chooses it with select_db()).
	 // [OPEN E9] On PHP 8.1+ a failed connection THROWS mysqli_sql_exception right here, before
	 //           check() ever runs. Which later lines can then never execute?
	 $this -> conn = new mysqli($host,$user,$pass);
   }
   //check
   // [NOTE] check(): verify the connection, choose the database and the character set.
   public function check()
    { 
	  // [NOTE] connect_error is a PROPERTY (no parentheses): the error text, or NULL when the connect worked.
	  if($this -> conn -> connect_error)
	   { 
	     // [NOTE] die() prints its message and stops the whole script.
	     //        It shows the raw MySQL message to the visitor - think about what that reveals.
	     die($this -> conn -> connect_error);
	   }
	  // echo 'Connected Sucsessfully';
	   // [NOTE] select_db() makes library_exam1 the default database. It returns true/false (not checked here).
	   $this -> conn -> select_db('library_exam1');
	   // [NOTE] set_charset('utf8mb4') = how bytes travel between PHP and MariaDB (Amharic needs UTF-8).
	   // [OPEN E8] The CONNECTION charset is only half of the story. Where is the data finally stored,
	   //           and which charset do those tables declare?
	   $this -> conn -> set_charset('utf8mb4');
	   
	}
	//get Connection
	// [NOTE] Getter: hands the mysqli object to the outside so pages can call $conn->prepare(...).
	public function getConn()
	{
	  return $this -> conn;
	}
}
// [NOTE] Build the object: host 127.0.0.1 (TCP), user root, password root.
$a = new Database('127.0.0.1','root','root');
// [NOTE] $conn lives in the global scope. register.php includes this file at top level, so it shares
//        that scope and can use $conn (an include done inside a function would not).
$conn = $a -> getConn();
// [OPEN E9/E10] check() is a separate call: forget it and no database is selected.
//    Under PHP 8.1+ default settings mysqli reports failures as EXCEPTIONS, not as false/NULL.
//    Tools you already know: the mysqli report-mode setting, and try/catch (as in PHPMailer).
//    Decide where errors are handled, so it works on an old (7.x) and a new (8.x) PHP.
$check = $a -> check();//idont understand about E9 just skip it and we will discuss about
