<?php
// ==========================================================
// $_ENV Superglobal Array
// ==========================================================
// $_ENV ማለት: server operating system environment variables
// ናቸው (PHP config, path settings...)
// ይሄ በጣም ጥቅም ላይ የማይውል array ነው (rarely used) ግን ማወቅ ጠቃሚ ነው
//
// ማስታወሻ: $_ENV ብዙ ጊዜ php.ini setting ላይ በ default disabled ነው
// (variables_order ውስጥ "E" ከሌለ empty ይታያል) - normal ነው
// ==========================================================

// ==========================================================
// $_REQUEST Superglobal Array
// ==========================================================
// $_REQUEST ማለት: $_GET + $_POST + $_COOKIE ሁሉንም አንድ ላይ ያደርጋል
// ማንኛውም method (GET ወይም POST ወይም COOKIE) ቢመጣ $_REQUEST ውስጥ ይገኛል
//
// ⚠️ ችግር: ከየት እንደመጣ በትክክል አታውቅም (GET ነው? POST ነው? Cookie ነው?)
// ስለዚህ real projects ላይ $_GET ወይም $_POST ብቻ መጠቀም ይመረጣል
// $_REQUEST ብዙ ጊዜ አይመከርም (ግን ማወቅ ጠቃሚ ነው)
// ==========================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>$_ENV & $_REQUEST Info</title>
</head>
<body>

<h2>⚙️ $_ENV Example</h2>

<?php
// print_r() ተጠቅመን ሙሉ array እናሳያለን (ካላወቅነው key names)
echo "<pre>";
print_r($_ENV);
echo "</pre>";

if (empty($_ENV)) {
    echo "($_ENV empty ነው - server setting ላይ disabled ሊሆን ይችላል, normal ነው)<br>";
}
?>

<hr>

<h2>📦 $_REQUEST Example</h2>

<?php
// ይሄ form ማንኛውንም method (GET/POST) ልትልክ ትችላለህ፣ $_REQUEST ሁለቱንም ይይዛል
if (isset($_REQUEST['test_value'])) {
    echo "Value Received (from GET, POST, or COOKIE): " . $_REQUEST['test_value'] . "<br>";
} else {
    echo "ገና test_value አልተላከም<br>";
}
?>

<form action="env_request_info.php?test_value=FromGET" method="GET">
  <button type="submit">Send via GET (?test_value=FromGET)</button>
</form><br>

<form action="env_request_info.php" method="POST">
  <input type="hidden" name="test_value" value="FromPOST">
  <button type="submit">Send via POST (hidden field)</button>
</form>

<br>
<a href="index.php">⬅️ Back to Menu</a>

</body>
</html>
