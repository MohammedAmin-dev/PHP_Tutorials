<?php
session_start();

// ==========================================================
// session_unset() vs session_destroy() ልዩነት (ካንተ typo bug ትዝ ይለኝ 😄)
// ==========================================================
// session_unset()   → session variables ብቻ ያጠፋል ($_SESSION empty ያደርገዋል)
// session_destroy() → session ራሱን ሙሉ በሙሉ ያጠፋል (server ላይ ካለው file ጋር)
// logout ላይ ሁለቱንም አብረው መጠቀም ደህና ነው (ካንተ delete.php/logout.php እንዳደረግከው)

session_unset();
session_destroy();

header('location:session_info.php');
exit();
?>
