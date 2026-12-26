<?php
session_start();

if (isset($_SESSION['requests']))
{
    $_SESSION['requests']++;
}
else
{
    $_SESSION['requests'] = 1;
}

echo 'Requests: ' . $_SESSION['requests'];

?>