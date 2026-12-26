PHP Superglobals Lesson - README
====================================

ይሄ lesson ስለ ሁሉም PHP Superglobal Arrays ነው። Superglobal ማለት
በማንኛውም ፋይል ውስጥ (function ውስጥ እንኳ) ያለ include/global keyword
መጠቀም የሚደረስበት array ማለት ነው።

Files (ቅደም ተከተል በዚህ መንገድ አንብብ)፦
------------------------------------
1. index.php            → ማውጫ (menu) - ከዚህ ጀምር
2. server_info.php       → $_SERVER (server, file, client, IP, browser raw info)
3. get_info.php          → $_GET (URL parameters)
4. post_info.php         → $_POST (form data - ካንተ ቀደም ፕሮጀክቶች ጋር ተመሳሳይ)
5. cookie_info.php        → $_COOKIE (browser ላይ የሚቀመጥ)
6. session_info.php + clear_session.php → $_SESSION (server ላይ የሚቀመጥ)
7. files_info.php         → $_FILES (upload info)
8. env_request_info.php   → $_ENV እና $_REQUEST
9. device_info.php        → JavaScript ተጠቅሞ device/browser/location/ISP
10. conn.php              → ባዶ PDO template (lesson ውስጥ ጥቅም ላይ አልዋለም)

⭐ ትልቁ ማጠቃለያ (Summary Table)
--------------------------------
$_SERVER  → server ራሱ በራሱ የሚሞላው (URL, IP, browser raw info, file paths)
$_GET     → URL ውስጥ ?key=value የተላከ
$_POST    → form method="POST" የተላከ
$_COOKIE  → browser ላይ የሚቀመጥ (ቀናት/ወራት ሊቆይ ይችላል)
$_SESSION → server ላይ የሚቀመጥ (browser ስትዘጋ ይጠፋል)
$_FILES   → file upload መረጃ (name, size, type, tmp_name, error)
$_ENV     → server environment settings (ብዙ ጊዜ disabled)
$_REQUEST → $_GET + $_POST + $_COOKIE ሁሉንም አንድ ላይ (rarely used)

ስለ Device/Location/ISP መረጃ (device_info.php)
------------------------------------------------
PHP ($_SERVER) ብቻውን ማምጣት የሚችለው: IP address, raw user agent string
(browser+OS ተቀላቅሎ)፣ language setting ብቻ ነው።

Screen size, exact OS name፣ CPU cores፣ GPS location፣ ISP name
ማምጣት የሚቻለው JavaScript (browser ራሱ ላይ የሚሮጥ ኮድ) ተጠቅመህ ብቻ ነው።
ስለዚህ device_info.php ውስጥ <script> ታያለህ - PHP ብቻ ስላልበቃ ነው።

⚠️ ማስታወሻ: ISP name እና GPS location ማምጣት INTERNET ያስፈልገዋል
(external API: ip-api.com ተጠቅመናል)። ካንተ AWebServer/Termux
ስልክ ላይ internet ከሌለ ያ ክፍል ብቻ አይሰራም - ቀሪው ሁሉም (screen size,
browser name, platform) ያለ internet ይሰራል።

Compatibility (ካንተ AWebServer ጋር)
-------------------------------------
ሁሉም ፋይሎች pure PHP + plain HTML (+ 1 JS file) ናቸው - ምንም CSS
framework፣ ምንም external PHP library የለም። AWebServer ላይ
directly upload አድርገህ መክፈት ትችላለህ።

ማድረግ ያለብህ (Try These)
--------------------------
1. server_info.php ክፈት፣ IP address ካንተ ስልክ ጋር አነጻጽር
2. get_info.php ላይ URL bar ውስጥ ?name=YourName ብለህ manually ቀይረው
3. cookie_info.php ላይ ስም አስቀምጥ፣ browser ዝጋ ከፍት፣ አሁንም እንዳለ ተመልከት
4. session_info.php ላይ refresh አድርግ ብዙ ጊዜ፣ count እየጨመረ ተመልከት
5. device_info.php ላይ Get My Location ተጫን (internet ካለህ)
