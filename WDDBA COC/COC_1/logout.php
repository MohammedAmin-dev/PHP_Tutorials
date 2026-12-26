<?php
// logout.php - ends the admin session.
// ማስታወሻ: ከዚህ በኋላ dashboard.php እንደገና login ይጠይቃል።
// [NOTE] session_start() first: PHP must load the session before it can empty it.
session_start();
// [NOTE] session_unset() clears the $_SESSION variables of this script (the session itself still exists).
session_unset();
// [NOTE] session_destroy() deletes the session data stored on the server. The PHPSESSID cookie stays in the
//        browser until it expires - it simply points to nothing now.
session_destroy();
// [NOTE] Redirect + exit(), the same pattern as login.php.
// [OPEN item 8] After logout, pressing the browser Back button may still show the old dashboard.
//           Why? And which response header tells a browser not to keep a copy of a page?
header('location: index.php');
exit();
?>