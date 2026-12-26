<?php

// ============================================================

// Ethiopia timezone -- so any date/time functions used later

// show the correct local time instead of default UTC.

// ============================================================

date_default_timezone_set('Africa/Addis_Ababa');



// ============================================================

// Show every PHP error on screen while developing (keep ON

// on the phone/Termux; turn display_errors OFF on production).

// ============================================================

error_reporting(E_ALL);

ini_set('display_errors', 1);



// Also log errors to a file so nothing is lost even if display

// is turned off later.

ini_set('log_errors', 1);

ini_set('error_log', __DIR__ . '/error.log');   // fixed: needs '/' before error.log



// Holds the success message to show after a successful upload.

$sucsess = '';



// ============================================================

// Make sure the upload folder exists before we ever try to

// move a file into it -- mkdir() runs once, only if missing.

// ============================================================

if (!is_dir('my_server')) {

    mkdir('my_server');

}



// ============================================================

// Only run the upload logic when the form was actually submitted

// (button name="upload" is what we check for).

// ============================================================

if (isset($_POST['upload'])) {



    // $_FILES['files']['name'] is an ARRAY (one entry per file

    // picked, because the input uses name="files[]").

    // count() tells us how many files were selected.

    $total = count($_FILES['files']['name']);



    // ========================================================

    // Loop through every selected file one by one.

    // $i starts at 0 (first file) and goes up to $total - 1

    // (last file). $i++ moves to the next file each round --

    // without it, $i would stay 0 forever (infinite loop).

    // ========================================================

    for ($i = 0; $i < $total; $i++) {



        // $i picks out THIS file's info from each parallel array.

        $name  = basename($_FILES['files']['name'][$i]);   // file's own name, path stripped

        $tmp   = $_FILES['files']['tmp_name'][$i];          // where PHP temporarily stored it

        $size  = $_FILES['files']['size'][$i];              // size in bytes

        $error = $_FILES['files']['error'][$i];             // 0 = no upload error



        // Only continue if PHP itself reported no upload error

        // for this specific file.

        if ($error == 0) {



            // Destination path inside our upload folder.

            $server = 'my_server/' . $name;



            // move_uploaded_file() moves the file from its

            // temporary location to our permanent folder.

            if (move_uploaded_file($tmp, $server)) {

                $sucsess = "$name, Uploaded Successfully";   // fixed: stray '[' removed, typo kept minimal

            } else {

                echo "$name, Failed to Upload!";

            }

        }

    }

}

?>



<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <title>Multiple File Upload</title>

  <style>

  body{

    font-family: Georgia;

    font-weight : bold;

    color: darkblue;

    background: rgba(2,0,0,0.5);

  }

  .box{

    margin: 100px auto;

    padding: 80px;

    min-height: 40vh;

    max-width: 50%;

    background: white;

    border-radius: 20px;

    box-shadow: 5px 5px 5px lightblue;

  }

  .box input{

    background: lightgray;

    color: darkblue;

    padding: 9px;

    border-radius: 13px;

    width: 80%;

  }

  .box button{

    background: darkblue;

    border-radius: 7px;

    padding: 12px;

    width: 90%;

    color: white;

    margin-top: 40px;

  }

  h3{

    color : green;

    font-weight: bold;

  }

  </style>

</head>

<body>



  <div class="box">

      <h1>You Can Upload Multiple Files</h1>



      <!-- enctype="multipart/form-data" is required for any

           form that uploads files -- without it, $_FILES stays

           empty no matter what you select. -->

      <form action="" method="post" accept-charset="utf-8" enctype="multipart/form-data">



        <h3><?php echo $sucsess; ?></h3>



        Choose Your Files :- <br>

        <!-- name="files[]" (with brackets) + multiple attribute

             is what turns $_FILES into arrays of files instead

             of a single file. -->

        <input type="file" name="files[]" multiple required>

        <br>

        <button type="submit" name="upload">Upload</button>



      </form>

  </div>



</body>

</html>

