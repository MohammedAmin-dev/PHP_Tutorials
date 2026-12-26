<?php

// ==========================================================

// $_SERVER Superglobal Array

// ==========================================================

// $_SERVER ማለት: ስለ SERVER እና ስለ CURRENT REQUEST መረጃ የያዘ

// PHP ራሱ በራስ-ሰር (automatically) የሚሞላው array ነው።

// ተጠቃሚው ምንም ሳይልክ PHP ራሱ ካለው environment መረጃ ይሰበስባል።

// ==========================================================

?>

<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <title>$_SERVER Info</title>

</head>

<body>



<h2>🖥️ Server Information (ስለ ሰርቨሩ)</h2>



<?php

// SERVER_NAME: የሰርቨሩ ስም (domain ወይም IP)

echo "Server Name (SERVER_NAME): " . $_SERVER['SERVER_NAME'] . "<br>";



// SERVER_SOFTWARE: ምን software እየሮጠ ነው (Apache, Nginx, AWebServer...)

echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";



// SERVER_ADDR: የሰርቨሩ IP address

echo "Server IP Address: " . $_SERVER['SERVER_ADDR'] . "<br>";



// SERVER_PORT: የትኛው port ላይ እየሮጠ ነው (ብዙ ጊዜ 80 ወይም 8080)

echo "Server Port: " . $_SERVER['SERVER_PORT'] . "<br>";



// DOCUMENT_ROOT: ፋይሎች የተቀመጡበት ትክክለኛ path በሰርቨሩ ላይ

echo "Document Root (Folder Path): " . $_SERVER['DOCUMENT_ROOT'] . "<br>";



echo "<br>";

echo "<h2>📄 File Information (ስለ ፋይሉ)</h2>";



// SCRIPT_NAME: የአሁኑ ፋይል path (ከ domain በኋላ)

echo "Script Name (File Path): " . $_SERVER['SCRIPT_NAME'] . "<br>";



// SCRIPT_FILENAME: ሙሉ file path በሰርቨሩ disk ላይ

echo "Script Filename (Full Path): " . $_SERVER['SCRIPT_FILENAME'] . "<br>";



// PHP_SELF: የአሁኑ ፋይል ስም (form action="" ውስጥ ብዙ ጊዜ ይጠቅማል)

echo "PHP Self (Current File): " . $_SERVER['PHP_SELF'] . "<br>";



// REQUEST_URI: ሙሉ URL path (query string ጨምሮ)

echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";



// REQUEST_METHOD: GET ወይስ POST የተላከው

echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";



echo "<br>";

echo "<h2>🌐 Client Information (ስለ ተጠቃሚው/ደንበኛው)</h2>";



// REMOTE_ADDR: ተጠቃሚው/ደንበኛው IP address (በጣም ጠቃሚ!)

echo "Your IP Address: " . $_SERVER['REMOTE_ADDR'] . "<br>";



// HTTP_USER_AGENT: ተጠቃሚው የትኛው browser/device እየተጠቀመ እንደሆነ የሚያሳይ ረጅም string

// (Chrome, Firefox, Android, iPhone ወዘተ - ራው ጽሁፍ ነው)

echo "User Agent (Browser/Device Raw Info): " . $_SERVER['HTTP_USER_AGENT'] . "<br>";



// HTTP_HOST: domain/host ስም (ማለትም ተጠቃሚው የገባበት address)

echo "Host: " . $_SERVER['HTTP_HOST'] . "<br>";



// HTTP_ACCEPT_LANGUAGE: ተጠቃሚው browser/phone ቋንቋ setting

echo "Preferred Language: " . $_SERVER['HTTP_ACCEPT_LANGUAGE'] . "<br>";



// HTTP_REFERER: ተጠቃሚው ከየት ገጽ እንደመጣ (ካለ) - ለምሳሌ ከ Google ወይስ ሌላ ገጽ

if (isset($_SERVER['HTTP_REFERER'])) {

    echo "Referrer (Came From): " . $_SERVER['HTTP_REFERER'] . "<br>";

} else {

    echo "Referrer: (Direct Visit - ቀጥታ ገብቷል)<br>";

}



echo "<br>";

echo "<h2>⏱️ Time Information</h2>";



// REQUEST_TIME: request የተላከበት timestamp (Unix time)

// date() ተጠቅመን ወደ readable format እንቀይረዋለን

echo "Request Time: " . date("g:i A", strtotime( $_SERVER['REQUEST_TIME'])) . "<br>";



?>



<br>

<a href="index.php">⬅️ Back to Menu</a>



</body>

</html>

