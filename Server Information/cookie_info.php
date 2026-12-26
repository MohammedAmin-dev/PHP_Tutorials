<?php
// ==========================================================
// $_COOKIE Superglobal Array
// ==========================================================
// Cookie ማለት: browser ላይ (ተጠቃሚው ስልክ/ኮምፒውተር) የሚቀመጥ
// ትንሽ data ነው። Server ራሱ ይልከዋል፣ browser ያስቀምጠዋል፣
// ቀጣይ visit ላይ browser ራሱ ይመልሰዋል።
//
// $_SESSION ጋር ልዩነት:
//   SESSION → server ላይ ይቀመጣል፣ browser ስትዘጋ ይጠፋል (default)
//   COOKIE  → browser ላይ ራሱ ይቀመጣል፣ ቀናት/ወራት ሊቆይ ይችላል
//
// Cookie ጥሩ ለ: "አስታውሰኝ" (remember me)፣ theme preference፣
// ተጠቃሚ ስንት ጊዜ እንደመጣ መቁጠር
// ==========================================================

// Cookie ማስቀመጥ: setcookie(name, value, expire_time)
// ካልተቀመጠ ገና ከሆነ አዲስ cookie እናስቀምጣለን
if (!isset($_COOKIE['visitor_name']) && isset($_POST['visitor_name'])) {

    // time() + (86400 * 30) ማለት: ከአሁን ጀምሮ ለ30 ቀናት ይቆይ ማለት ነው
    // 86400 = 1 ቀን በሰከንድ (60 x 60 x 24)
    setcookie('visitor_name', $_POST['visitor_name'], time() + (86400 * 30));

    // ማስታወሻ: cookie ልክ እንደተቀመጠ በዚያው request ውስጥ $_COOKIE ላይ
    // ወዲያውኑ አይታይም - page refresh ካደረግህ በኋላ ነው የሚታየው
    echo "<script>alert('Cookie Saved! Refresh the page to see it.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_COOKIE Info</title>
</head>
<body>

<h2>🍪 $_COOKIE Example</h2>

<?php
// Cookie ካለ እናሳያለን
if (isset($_COOKIE['visitor_name'])) {
    echo "Welcome Back, " . $_COOKIE['visitor_name'] . "! (Cookie ውስጥ ተቀምጦ ነበር)<br>";
    echo "ይሄ ማለት ካንተ browser ውስጥ ቀደም ብለህ ስም አስቀምጠሃል።<br><br>";
} else {
    echo "ገና Cookie የለም። ስምህን ከታች አስገባ።<br><br>";
}
?>

<form action="cookie_info.php" method="POST">
  <input type="text" name="visitor_name" placeholder="Enter Your Name" required>
  <button type="submit">Save as Cookie</button>
</form>

<br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
