<?php
// ==========================================================
// $_FILES Superglobal Array
// ==========================================================
// ካንተ profile upload ፕሮጀክቶች ላይ ተጠቅመህበታል! አሁን parts በጥልቀት እንይ።
//
// $_FILES ማለት: ተጠቃሚው file (ፎቶ፣ ፒዲኤፍ...) ሲልክ
// ስለ ፋይሉ 5 ነገሮች የያዘ array ነው
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_FILES Info</title>
</head>
<body>

<h2>📁 $_FILES Example</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['myfile'])) {

    $file = $_FILES['myfile'];

    // name: ፋይሉ ኦሪጅናል ስም (ተጠቃሚው phone ላይ የነበረው ስም)
    echo "File Name: " . $file['name'] . "<br>";

    // type: ፋይሉ አይነት (MIME type) - image/jpeg, image/png, application/pdf...
    echo "File Type: " . $file['type'] . "<br>";

    // tmp_name: server ላይ ጊዜያዊ (temporary) የተቀመጠበት path
    // move_uploaded_file() ጋር ካንተ ቀደም ኮድ ውስጥ ተጠቅመህበታል
    echo "Temporary Path: " . $file['tmp_name'] . "<br>";

    // size: ፋይሉ መጠን በ bytes (1024 bytes = 1 KB)
    $size_kb = round($file['size'] / 1024, 2);
    echo "File Size: " . $file['size'] . " bytes (≈ " . $size_kb . " KB)<br>";

    // error: 0 ማለት ችግር የለም ማለት ነው (ሌላ number ከሆነ የተለያየ ችግር አለ)
    echo "Error Code: " . $file['error'] . " (0 = No Error ✅)<br>";

} else {
    echo "ገና ፋይል አልላክህም። ከታች ምረጥ።<br>";
}
?>

<br>
<form action="files_info.php" method="POST" enctype="multipart/form-data">
  <input type="file" name="myfile" required>
  <button type="submit">Upload & Inspect</button>
</form>

<br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
