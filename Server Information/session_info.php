<?php
session_start();

// ==========================================================
// $_SESSION Superglobal Array
// ==========================================================
// ካንተ login/register ፕሮጀክቶች ላይ ብዙ ተጠቅመሃል! አሁን በጥልቀት እንይ።
//
// Session ማለት: server ላይ (browser ላይ አይደለም!) የሚቀመጥ data ነው።
// browser ደግሞ "session ID" ብቻ (ትንሽ ቁጥር/ጽሁፍ) cookie አድርጎ ይይዛል።
// browser ስትዘጋ (ወይም logout ስታደርግ) session ይጠፋል።
//
// $_COOKIE ጋር ልዩነት:
//   SESSION → data server ላይ ነው የሚቀመጠው (ደህንነቱ የተጠበቀ)
//   COOKIE  → data browser ላይ ነው የሚቀመጠው (ተጠቃሚው ማየት/መቀየር ይችላል)
//
// ስለዚህ password/sensitive data ለ SESSION ትጠቀማለህ፣
// COOKIE ግን ለ theme/preference ብቻ ይመረጣል
// ==========================================================

// session_start() ማለት: session ስራ ጀምር/ቀጥል ማለት ነው
// ይሄ ሁልጊዜ ፋይል መጀመሪያ ላይ መጻፍ አለበት (ካንተ ቀደም ኮድ ውስጥ እንዳደረግከው)

// Visit count example: ተጠቃሚው ስንት ጊዜ ገጹን እንደከፈተ እንቆጥራለን
if (!isset($_SESSION['visit_count'])) {
    // ገና ካልኖረ 1 ብለን እንጀምራለን
    $_SESSION['visit_count'] = 1;
} else {
    // ካለ ደግሞ 1 እንጨምርበታለን (page refresh በተደረገ ቁጥር ይጨምራል)
    $_SESSION['visit_count'] = $_SESSION['visit_count'] + 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_SESSION Info</title>
</head>
<body>

<h2>🔐 $_SESSION Example</h2>

<p>ይሄንን ገጽ Refresh ስታደርግ (F5) count ይጨምራል - session ስለቆየ ነው!</p>

<?php
echo "You Visited This Page: " . $_SESSION['visit_count'] . " times<br><br>";

// ማንኛውም custom data session ውስጥ ማስቀመጥ ትችላለህ
if (!isset($_SESSION['first_visit_time'])) {
    $_SESSION['first_visit_time'] = date("Y-m-d R:i:s");
}
echo "First Visit Time (This Session): " . $_SESSION['first_visit_time'] . "<br>";
?>

<br>
<a href="session_info.php">🔄 Refresh Page (Count ይጨምራል)</a><br><br>
<a href="clear_session.php">🗑️ Clear Session (count ወደ 0)</a><br><br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
