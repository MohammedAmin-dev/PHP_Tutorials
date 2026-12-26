<?php



date_default_timezone_set('Africa/Addis_Ababa');



ini_set('display_errors', 0);

ini_set('log_errors', 1);

ini_set('error_log', __DIR__ . '/error.log');



if (!is_dir('Uploads')) {

    mkdir(__DIR__ .'/Uploads/');

}



$errors = [];

$success = [];



if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $total_files = count($_FILES['files']['name']);



    $max_limit = 2 * 1024 * 1024; // 2 MB per file

    $limit = 3; // Maximum 3 files per upload



    $allowed = ['jpeg', 'jpg', 'png', 'pdf', 'mp3', 'mp4'];



    $folder = 'Uploads/';



    if ($total_files > $limit) {



        $errors[] = [

            'name' => '',

            'message' => "You can upload a maximum of $limit files at once"

        ];



    } else {



        for ($a = 0; $a < $total_files; $a++) {



            $name = basename($_FILES['files']['name'][$a]);

            $size = $_FILES['files']['size'][$a];

            $tmp = $_FILES['files']['tmp_name'][$a];

            $error = $_FILES['files']['error'][$a];



            $MB = $size / 1024 / 1024;



            $ext = strtolower(

                pathinfo($name, PATHINFO_EXTENSION)

            );



            $server = $folder . $name;



            // PHP-level upload error

            if ($error != 0) {



                $errors[] = [

                    'name' => $name,

                    'message' => 'Upload error occurred'

                ];



                continue;

            }



            // File type check

            if (!in_array($ext, $allowed)) {



                $errors[] = [

                    'name' => $name,

                    'message' => 'Invalid file type'

                ];



                continue;

            }



            // Size check

            if ($size > $max_limit) {



                $errors[] = [

                    'name' => $name,

                    'message' => 'Exceeds 2MB limit'

                ];



                continue;

            }



            // Duplicate check

            if (file_exists($server)) {



                $errors[] = [

                    'name' => $name,

                    'message' => 'File already exists'

                ];



                continue;

            }



            // Move the file

            if (move_uploaded_file($tmp, $server)) {



                $success[] = [

                    'name' => $name,

                    'size' => $size

                ];



            } else {



                $errors[] = [

                    'name' => $name,

                    'message' => 'Could not move file'

                ];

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



* {

    box-sizing: border-box;

}



body {

    margin: 0;

    min-height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 20px;

    font-family: Georgia, serif;

    color: darkblue;

    background: rgba(2, 0, 0, .6);

}



.box {

    width: 80%;

    max-width: 400px;

    padding: clamp(20px, 5vw, 60px);

    background: white;

    border-radius: 20px;

    box-shadow: 10px 10px 20px lightblue;

}



input {

    width: 100%;

    padding: 12px;

    background: lightgray;

    border: 3px solid #ddd;

    border-radius: 13px;

    font-size: 16px;

}



input:focus {

    outline: none;

    border-color: darkblue;

}



button {

    width: 100%;

    margin-top: 25px;

    padding: 13px;

    color: white;

    background: darkblue;

    border: 0;

    border-radius: 7px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

}



button:hover {

    background: blue;

}



.success {

    color: #166534;

    background: #dcfce7;

    padding: 12px;

    border-radius: 10px;

    border-left: 5px solid green;

}



.error {

    color: #991b1b;

    background: #fee2e2;

    padding: 12px;

    border-radius: 10px;

    border-left: 5px solid red;

}



.file {

    padding: 10px;

    margin: 8px 0;

    border-radius: 8px;

    background: #f1f1f1;

}



@media (max-width: 600px) {



    body {

        padding: 10px;

    }



    .box {

        padding: 20px;

        border-radius: 15px;

    }



    h1 {

        font-size: 25px;

    }

}



</style>



</head>



<body>



<div class="box">



<h1>You Can Upload Multiple Files</h1>



<!-- SUCCESS RESULTS -->



<?php if (!empty($success)): ?>



    <?php foreach ($success as $file): ?>



        <div class="file success">



            <?= htmlspecialchars($file['name']) ?>



            — Uploaded Successfully



            (<?= number_format($file['size'] / 1024, 1) ?> KB)



        </div>



    <?php endforeach; ?>



<?php endif; ?>





<!-- ERROR RESULTS -->



<?php if (!empty($errors)): ?>



    <?php foreach ($errors as $err): ?>



        <div class="file error">



            <?= htmlspecialchars($err['name']) ?>



            <?= $err['name'] ? ':' : '' ?>



            <?= htmlspecialchars($err['message']) ?>



        </div>



    <?php endforeach; ?>



<?php endif; ?>





<form

    action=""

    method="post"

    accept-charset="utf-8"

    enctype="multipart/form-data"

>



    Choose Your Files:<br>



    <input

        type="file"

        name="files[]"

        multiple

        required

    >



    <br>



    <button type="submit">

        Upload

    </button>



</form>



</div>



</body>



</html>