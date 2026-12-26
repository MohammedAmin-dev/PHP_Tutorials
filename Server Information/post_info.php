<?php
// ==========================================================
// $_POST Superglobal Array
// ==========================================================
// $_POST ማለት: form method="POST" ተጠቅሞ የተላከ data ይይዛል
// ካንተ ቀደምት ፕሮጀክቶች ውስጥ (register, login) ብዙ ተጠቅመሃል!
//
// ልዩነት ከ $_GET:
//   POST data URL ላይ አይታይም (ስውር ነው)
//   POST ለ password/sensitive data ይመረጣል
//   POST data amount limit የለውም (GET ግን ትንሽ limit አለው)
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_POST Info</title>
</head>
<body>

<h2>📮 $_POST Example</h2>

<?php
// REQUEST_METHOD ን በ $_SERVER (ቀደም ያየኸው) ተጠቅመን POST መሆኑን እናረጋግጣለን
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // isset() ተጠቅመን field ራሱ መላኩን እናረጋግጣለን
    if (isset($_POST['device_name'])) {
        echo "የገባው Device Name: " . $_POST['device_name'] . "<br>";
    }

    if (isset($_POST['feedback'])) {
        echo "የገባው Feedback: " . $_POST['feedback'] . "<br>";
    }

} else {
    echo "ገና ምንም አልላክህም። ከታች ያለውን form ሙላ።<br>";
}
?>

<br>
<form action="post_info.php" method="POST">
  <label>Device Name:-</label><br>
  <input type="text" name="device_name" placeholder="e.g. Android A05" required><br><br>

  <label>Feedback:-</label><br>
  <textarea name="feedback" placeholder="Write anything..."></textarea><br><br>

  <button type="submit">Send via POST</button>
</form>

<br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
