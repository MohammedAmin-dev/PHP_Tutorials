<?php
//cookie must set before all header content like echo html metadat...
//setcookie(name,value,time to be expired)
//can return true or false (1,0)..boolean


if( setcookie('username','aminu',time()+5))
{
   echo 'Cookie is Saved Sucsessfully For 5 sec!<br>';



//$cookie = $_COOKIE['username'];

if(isset($_COOKIE['username']))
{
  echo 'Your Cookie Is :- '.$_COOKIE['username'];

}
else
{
  echo 'Your Cookie was Expired!!';
}

}
else
{
  echo 'Cookie Sent Refresh The Page To See It!!';
}


?>