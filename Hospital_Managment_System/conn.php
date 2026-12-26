<?php

date_default_timezone_set('Africa/Addis_Ababa');



// Keep these ON while developing so PHP errors show up on screen

// instead of a blank white page. Turn display_errors to 0 when the

// site goes live (production), errors will still be written to

// error.log instead.

error_reporting(E_ALL);

ini_set('display_errors', 1);

ini_set('log_errors', 1);

ini_set('error_log', __DIR__ . '/error.log');



$conn = new mysqli('127.0.0.1', 'root', 'root');



if ($conn->connect_error) {

    die('Database Connection Failed: ' . $conn->connect_error);

}



$conn->select_db('Dessei_General_Hospital');

$conn->set_charset('utf8mb4');

/*

// NOTE: this file is only ever include()'d and has nothing but PHP

// in it, so it intentionally has NO closing "?>" tag below. If a

// closing tag is followed by even one blank line, that blank line

// is real output, and it will break header('location:...') in

// every page that includes this file (a "headers already sent"

// error), so leaving the tag off is correct, not a mistake.

*/

