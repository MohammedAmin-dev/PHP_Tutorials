<?php
// ==========================================================
// $_GET Superglobal Array
// ==========================================================
// $_GET ማለት: URL ውስጥ ከ "?" በኋላ የተላከ data ይይዛል
// ለምሳሌ: page.php?name=Mame&city=Dessie
//   $_GET['name'] = "Mame"
//   $_GET['city'] = "Dessie"
//
// GET data URL bar ላይ ስለሚታይ (ሁሉም ሰው ያየዋል)፣
// password ወይም sensitive info ለ GET አትጠቀም!
// GET ጥሩ ለ: search keyword, page number, filter, ID ማስተላለፍ
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_GET Info</title>
</head>
<body>

<h2>🔗 $_GET Example</h2>

<?php
// isset() ተጠቅመን ማረጋገጥ አለብን URL ላይ ?name= ካለ (ካልኖረ error እናገኛለን)
if (isset($_GET['name'])) {
    echo "URL ላይ የተላከው ስም: " . $_GET['name'] . "<br>";
} else {
    echo "ገና name አልተላከም። ከታች ያለውን link ተጫን።<br>";
}

if (isset($_GET['device'])) {
    echo "URL ላይ የተላከው Device: " . $_GET['device'] . "<br>";
}
?>

<br>
<!-- ይሄ link ራሱ URL ውስጥ ?name=... ?device=... ይጨምራል -->
<a href="get_info.php?name=Mame&device=Android">
  🔗 Try Link: ?name=Mame&device=Android
</a><br><br>

<!-- Form ጋር ደግሞ GET መላክ ትችላለህ (method="GET") -->
<form action="get_info.php" method="GET">
  <input type="text" name="name" placeholder="Enter Name">
  <button type="submit">Send via GET</button>
</form>

<br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
