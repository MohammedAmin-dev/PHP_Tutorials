<?php
// =====================================================================
// decrypt.php  -  Encrypted Token ን ወደ ዋናው Message መመለስ
// Algorithm : AES-256-GCM  (PHP OpenSSL extension)
// አብሮ የሚሰራ ፋይል: encrypt.php  (ሁለቱም ተመሳሳይ KEY መጠቀም አለባቸው)
//
// ይህ ፋይል በ 6 ደረጃ ይሰራል (ከ encrypt.php ተቃራኒ ቅደም ተከተል):
//   1. KEY ማዘጋጀት (ከ encrypt.php ጋር ተመሳሳይ)
//   2. Token መቀበል            ->  $_POST['token']
//   3. Base64 መፍታት            ->  base64_decode($token, true)   => binary
//   4. ሶስት ቦታ መቁረጥ           ->  substr()  =>  IV, TAG, CIPHER
//   5. መፍታት                  ->  openssl_decrypt(...)  =>  plaintext ወይም false
//   6. ውጤቱን በደህና ማሳየት       ->  htmlspecialchars()
//
// HTML + PHP ብቻ ነው (CSS የለም፣ JavaScript የለም)።
// ጥልቅ ማብራሪያ (በተለይ openssl_encrypt እና openssl_decrypt ልዩነት): README.txt
// =====================================================================


// ---------------------------------------------------------------------
// 1. KEY  -  ከ encrypt.php ጋር 100% ተመሳሳይ መሆን አለበት
// ---------------------------------------------------------------------
// Encryption እና Decryption "symmetric" ናቸው: አንድ ተመሳሳይ KEY ሁለቱንም ይሰራል።
// አንድ ፊደል እንኳ ቢለይ openssl_decrypt() false ይመልሳል።
// (ደህንነት ማስታወሻ: README.txt ክፍል 10)
$key = hash('sha256', 'My_First_Private_Key', true);


// ---------------------------------------------------------------------
// 2. SETTINGS  -  ከ encrypt.php ጋር ተመሳሳይ መሆን አለባቸው
// ---------------------------------------------------------------------
$cipher_algo = 'aes-256-gcm';
$iv_length   = 12;   // Token የመጀመሪያው 12 byte = IV
$tag_length  = 16;   // ቀጣዩ 16 byte = TAG   (የቀረው ሁሉ = CIPHERTEXT)


// ---------------------------------------------------------------------
// 3. ተለዋዋጮች መጀመሪያ ባዶ ይሆናሉ
// ---------------------------------------------------------------------
$message = '';      // የተፈታው Message
$success = false;   // መፍታት ተሳክቷል?  (ለምን bool እንደሚያስፈልግ ከታች ተመልከት)
$error   = '';      // የስህተት መልዕክት
$parts   = [];      // Learning View ሰንጠረዥ መረጃ


// ---------------------------------------------------------------------
// 4. Form ከተላከ (POST) ብቻ ኮዱ ይሰራል
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // `??` = null coalescing: ከሌለ '' (ባዶ)።
    $token = $_POST['token'] ?? '';

    // token[]=a  ዓይነት array እንዳይገባ string መሆኑን እናረጋግጣለን (trim() ይጠብቃል)።
    if (!is_string($token)) {
        $token = '';
    }

    // trim(): ኮፒ አድርጎ ሲለጠፍ በአጋጣሚ የሚገባ ባዶ ቦታ/አዲስ መስመር ከጫፍ ያስወግዳል።
    $token = trim($token);

    if ($token === '') {

        $error = 'እባክዎ Token ያስገቡ!';

    } else {

        // -------------------------------------------------------------
        // 5. base64_decode(string $string, bool $strict = false)
        // -------------------------------------------------------------
        // base64_encode ተቃራኒ ነው: ፊደላቱን ወደ ዋናው BINARY ይመልሳል።
        // 2ኛው argument `true` = STRICT mode: ከ Base64 ፊደላት ውጭ የሆነ ነገር ካለ
        // false ይመልሳል። `true` ባትጽፍ ግን ልክ ያልሆኑትን በዝምታ ይጥላቸዋል እና
        // የተበላሸ ዳታ ወደ openssl_decrypt ይሄዳል (ስህተቱ አይታወቅም)።
        // RETURN: string (binary) ወይም false።
        $decoded = base64_decode($token, true);

        if ($decoded === false) {

            $error = 'Invalid Base64 data! (Token ሙሉ በሙሉ መገለበጡን አረጋግጥ)';

        } elseif (strlen($decoded) < $iv_length + $tag_length + 1) {

            // ዝቅተኛው ርዝመት: IV(12) + TAG(16) + ቢያንስ 1 byte CIPHER = 29 byte።
            // strlen() እዚህ binary bytes ይቆጥራል (mb_strlen አይደለም - binary ላይ ስህተት ነው)።
            // ይህ ፍተሻ ባይኖር substr() ባዶ ዋጋ ይመልስ ነበር (PHP 7 ላይ false)።
            $error = 'Token በጣም አጭር ነው!';

        } else {

            // ---------------------------------------------------------
            // 6. substr(string $string, int $offset, ?int $length = null)
            // ---------------------------------------------------------
            // offset የሚጀምረው ከ 0 ነው። length ከተተወ እስከ መጨረሻ ይወስዳል።
            //
            //   byte:  0              12                28                 መጨረሻ
            //          |--- IV (12) ---|---- TAG (16) ----|--- CIPHERTEXT ---|
            //
            // binary ላይ substr() ትክክል ነው፤ mb_substr() ግን አይሆንም
            // (ፊደላትን ሳይሆን bytes ነው የምንቆርጠው)።
            $iv_from_data     = substr($decoded, 0, $iv_length);                 // 0  .. 11
            $tag_from_data    = substr($decoded, $iv_length, $tag_length);       // 12 .. 27
            $cipher_from_data = substr($decoded, $iv_length + $tag_length);      // 28 .. መጨረሻ

            // Learning View መረጃ (መፍታቱ ቢወድቅ እንኳ ክፍሎቹን ማየት ይቻላል)።
            $parts[] = ['IV (12 bytes)',  strlen($iv_from_data),     bin2hex($iv_from_data)];
            $parts[] = ['TAG (16 bytes)', strlen($tag_from_data),    bin2hex($tag_from_data)];
            $parts[] = ['CIPHERTEXT',     strlen($cipher_from_data), substr(bin2hex($cipher_from_data), 0, 64) . ' ...'];

            // ---------------------------------------------------------
            // 7. openssl_decrypt()
            // ---------------------------------------------------------
            // openssl_decrypt($data, $cipher_algo, $passphrase, $options, $iv,
            //                 $tag, $aad)
            //
            //   1  $data        = CIPHERTEXT ብቻ (IV እና TAG ን አውጥተህ!)
            //                     encrypt ውስጥ ግን እዚህ ቦታ plaintext ነበር።
            //   2  $cipher_algo = 'aes-256-gcm'      (ተመሳሳይ)
            //   3  $passphrase  = KEY                 (ተመሳሳይ)
            //   4  $options     = OPENSSL_RAW_DATA    (ተመሳሳይ ግድ ነው - $data raw
            //                     binary መሆኑን ይነግራል)
            //   5  $iv          = ከ token የቆረጥነው IV (ተመሳሳይ ግድ ነው)
            //   6  $tag         = BY VALUE = "ግብዓት" (input): ከ token የቆረጥነው TAG።
            //                     encrypt ውስጥ ግን &$tag by REFERENCE ውጤት ነበር!
            //   7  $aad         = encrypt ላይ የተጠቀምከው ተመሳሳይ (እዚህ አልተጠቀምንም)
            //
            //   ልብ በል: decrypt ውስጥ $tag_length parameter የለም። ርዝመቱ ከ $tag
            //   string ራሱ ይታወቃል።
            //
            // RETURN: string (ዋናው plaintext፣ byte-በ-byte ተመሳሳይ) ወይም false።
            // GCM ውስጥ ውጤቱ ሁለት ብቻ ነው: ትክክለኛው Message  ወይም  false።
            // ትርጉም የሌለው የተበላሸ ጽሑፍ ፈጽሞ አይመለስም (ይህ የ TAG ስራ ነው)።
            $decrypted = openssl_decrypt(
                $cipher_from_data,
                $cipher_algo,
                $key,
                OPENSSL_RAW_DATA,
                $iv_from_data,
                $tag_from_data
            );

            // `=== false` (strict) ግድ ነው! ትክክለኛው Message "0" ሊሆን ይችላል፣
            // እና "0" እና '' PHP ውስጥ falsy ናቸው። `if (!$decrypted)` ብትጽፍ
            // ትክክለኛ "0" Message እንደ ስህተት ይቆጠር ነበር።
            // ለዚህ ነው ስኬቱን በ $success (bool) የምንይዘው: `$message !== ''` ባዶ
            // Message ን ሊያሳስት ይችላል።
            if ($decrypted === false) {

                // false የሚመለስባቸው ምክንያቶች: KEY የተሳሳተ፣ Token አንድ byte እንኳ
                // የተቀየረ ወይም የተቆረጠ፣ በሌላ KEY የተመሰጠረ Token፣ ወይም $options ልዩነት።
                $error = 'Decryption failed! (KEY የተሳሳተ፣ Token የተቀየረ ወይም የተቆረጠ ሊሆን ይችላል)';

            } else {

                $message = $decrypted;
                $success = true;
            }
        }
    }
}


// ---------------------------------------------------------------------
// ጥያቄህ: "Refresh ሳደርግ token ይቀየራል፣ ታዲያ decrypt እንዴት ያውቀዋል?"
// ---------------------------------------------------------------------
// መልስ: Decrypt "ጽሑፉን አያውቅም"። የሚያደርገው ይህ ነው:
//   * ተመሳሳይ KEY (ከ ፋይሉ ውስጥ)
//   * በ token ውስጥ የተቀመጠውን IV እና TAG (ከ token መጀመሪያ የተቆረጡ)
//   ሶስቱ ትክክል ከሆኑ ዋናውን Message ያወጣል፣ አንዱ ቢለይ false ይሆናል።
// ሁልጊዜ አዲስ IV ስለሚመነጭ ተመሳሳይ Message ሲመሰጠር token ይለያያል፣ ግን ሁሉም ትክክል ነው።
// ይህ ጥሩ ባህሪ ነው: አንድ ሰው ሁለት token ቢያይ ተመሳሳይ Message መሆኑን አያውቅም።
//
// ---------------------------------------------------------------------
// TRY THIS - ለመለማመድ (ራስህ ሞክር)
// ---------------------------------------------------------------------
//  1. Token ከ encrypt.php ኮፒ አድርግ -> እዚህ ለጥፍ -> Message ተመለሰ?
//  2. Token መካከል አንድ ፊደል ቀይር -> "Decryption failed" ለምን ይመጣል? (TAG)
//  3. Token መጨረሻ ላይ ፊደል ጨምር ወይም ቀንስ -> ምን ስህተት ይመጣል? (Base64 / ርዝመት)
//  4. KEY ን አንድ ፊደል ቀይር -> ምን ይሆናል?
//  5. አንድ ሰው Token ን ቢያገኝ KEY ሳያውቅ ማንበብ ይችላል? (አይችልም - ለምን?)
//  6. Option: ይህን ኮድ ወደ function ቀይር:
//        function decrypt_text(string $token, string $key): string|false
//     (ዋናው Message ወይም false ይመልሳል። በ function ውስጥ die() አለመጠቀም ለምን ይሻላል?)
// ተጨማሪ Options (CBC+HMAC, libsodium) እና ደህንነት: README.txt ክፍል 9-10
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decrypt Message</title>
</head>

<body>

    <h1>Decrypt Your Token</h1>

    <!-- ወደ ሌላው ገጽ የሚወስድ ማገናኛ። -->
    <p><a href="encrypt.php">Encrypt</a> | <a href="decrypt.php">Decrypt</a></p>

    <!-- Form ወደዚሁ ገጽ በ POST ይላካል። name="token" ማለት $_POST['token'] ነው። -->
    <form method="POST" action="">

        <label for="token">Paste your encrypted token:</label>

        <br><br>

        <textarea
            id="token"
            name="token"
            cols="50"
            rows="6"
            placeholder="Paste the token from encrypt.php here..."
            required
        ></textarea>

        <br><br>

        <button type="submit" name="submit">Decrypt</button>

    </form>

    <!-- ስህተት ካለ ያሳያል። ሁልጊዜ htmlspecialchars (XSS መከላከያ)። -->
    <?php if ($error !== ''): ?>

        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

    <?php endif; ?>

    <!-- መፍታት ከተሳካ ብቻ Message ያሳያል (ለዚህ ነው $success bool የሆነው)። -->
    <?php if ($success): ?>

        <h2>Decrypted Message</h2>

        <!-- ቅደም ተከተል አስፈላጊ ነው: መጀመሪያ htmlspecialchars (escape)፣ ከዚያ nl2br
             (አዲስ መስመር ወደ br ይቀይራል)። ተገልብጦ ቢሆን XSS ቀዳዳ ይፈጠር ነበር።
             ENT_SUBSTITUTE: ልክ ያልሆነ UTF-8 ቢኖር ባዶ ሳይሆን የመተካት ምልክት ያሳያል። -->
        <p><?= nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p>

    <?php endif; ?>

    <!-- ሰንጠረዡ Token ከተቆረጠ በኋላ ይታያል (መፍታቱ ቢወድቅም ክፍሎቹን ማየት ትችላለህ)። -->
    <?php if (!empty($parts)): ?>

        <h2>Learning View - የ Token አካላት</h2>

        <table border="1" cellpadding="6">
            <tr>
                <th>Part</th>
                <th>Bytes</th>
                <th>Hex</th>
            </tr>
            <?php foreach ($parts as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $row[1] ?></td>
                    <td><?= htmlspecialchars($row[2], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>

</body>
</html>
