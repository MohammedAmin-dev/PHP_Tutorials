<?php
$configPath = '/sdcard/path/to/mysqladmin/config.inc.php';   // ⬅️ ትክክለኛ path ራስህ ተካ

// ------------------------------------------------------
// Step 1: ⚠️ ወሳኝ! Backup መጀመሪያ (ካልሰራ እንዳንጠፋ)
// ------------------------------------------------------
if (!file_exists($configPath)) {
    die("Config file not found at this path!");
}
copy($configPath, $configPath . '.backup');   // ⬅️ ካንተ File Handling Course copy() ትዝ ይበልህ!

// ------------------------------------------------------
// Step 2: ፋይል ይዘት አንብብ
// ------------------------------------------------------
$content = file_get_contents($configPath);

// ------------------------------------------------------
// Step 3: Line ቀድሞ አለ? ካለ ቀይር, ከሌለ ጨምር
// ------------------------------------------------------
if (strpos($content, 'AllowNoPassword') !== false) {
    // ቀድሞ አለ -> false ን true አድርግ
    $content = preg_replace(
        "/\\\$cfg\['Servers'\]\[\\\$i\]\['AllowNoPassword'\]\s*=\s*(true|false);/",
        "\$cfg['Servers'][\$i]['AllowNoPassword'] = true;",
        $content
    );}
 else {
    // የለም -> መጨረሻ ላይ ጨምር (ከ ?> በፊት ካለ)
    $content = str_replace('?>', "\n\$cfg['Servers'][\$i]['AllowNoPassword'] = true;\n?>", $content);
}

// ------------------------------------------------------
// Step 4: ተመልሶ ፋይል ውስጥ ፃፍ
// ------------------------------------------------------
file_put_contents($configPath, $content);

echo "✅ Config updated! Backup saved as config.inc.php.backup";

?>>