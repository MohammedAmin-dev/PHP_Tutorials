<?php
// =====================================================================
// encrypt.php  -  Message ን ወደ ሚስጥራዊ Token መቀየር
// Algorithm : AES-256-GCM  (PHP OpenSSL extension)
// አብሮ የሚሰራ ፋይል: decrypt.php  (ሁለቱም ተመሳሳይ KEY መጠቀም አለባቸው)
//
// ይህ ፋይል በ 6 ደረጃ ይሰራል:
//   1. KEY ማዘጋጀት        ->  hash('sha256', ..., true)
//   2. Message መቀበል       ->  $_POST['text']
//   3. IV ማመንጨት          ->  random_bytes(12)
//   4. መመስጠር             ->  openssl_encrypt(...)  =>  $cipher_text  +  $tag
//   5. ማገናኘት             ->  $iv . $tag . $cipher_text
//   6. ወደ text መቀየር      ->  base64_encode(...)
//
// HTML + PHP ብቻ ነው (CSS የለም፣ JavaScript የለም)።
// ጥልቅ ማብራሪያ (በተለይ openssl_encrypt እና openssl_decrypt ልዩነት): README.txt
// =====================================================================


// ---------------------------------------------------------------------
// 1. KEY
// ---------------------------------------------------------------------
// hash(algorithm, data, binary)
//   - 'sha256'              : SHA-256 algorithm (output = 256 bit = 32 byte)
//   - 'My_First_Private_Key': የምስጢር ቃልህ (passphrase)
//   - true                  : ውጤቱን raw BINARY (32 byte) አድርግ። `true` ባትጽፍ
//                             64 ፊደላት hex text ይመልሳል (አጠቃቀሙ ሌላ ነው)።
// AES-256 ትክክለኛ 32 byte KEY ስለሚፈልግ `true` መጻፍ ግድ ነው።
// *** decrypt.php ውስጥ ያለው ይህ መስመር ከዚህ ጋር 100% ተመሳሳይ መሆን አለበት። ***
//
// SECURITY NOTE (ለመማሪያ ብቻ ነው):
//   * KEY ን በ source code ውስጥ መጻፍ በእውነተኛ project አደገኛ ነው።
//     Option: ከ web folder ውጭ ያለ config ፋይል፣ ወይም getenv('APP_KEY')።
//   * sha256(passphrase) ለሰው-ለተጻፈ password በቂ አይደለም (በጣም ፈጣን ስለሆነ)።
//     Option: hash_pbkdf2()  ወይም  random_bytes(32) ን አንድ ጊዜ አመንጭቶ ማስቀመጥ።
$key = hash('sha256', 'My_First_Private_Key', true);


// ---------------------------------------------------------------------
// 2. SETTINGS  (decrypt.php ውስጥ ያሉት 3ቱ ከዚህ ጋር ተመሳሳይ መሆን አለባቸው)
// ---------------------------------------------------------------------
$cipher_algo = 'aes-256-gcm';  // algorithm + key size + mode
//   AES = Advanced Encryption Standard | 256 = KEY 256 bit (32 byte)
//   GCM = Galois/Counter Mode: ሚስጥር ያደርጋል፣ token መቀየሩንም ያውቃል (tag)።
$iv_length   = 12;             // ለ GCM የሚመከር IV መጠን: 12 byte
$tag_length  = 16;             // Authentication Tag: 16 byte (ከፍተኛው መጠን)
// Option: በ magic number ፈንታ  openssl_cipher_iv_length($cipher_algo)  (12 ይመልሳል)።
// Option: የሚደገፉ algorithms ዝርዝር ለማየት:  print_r(openssl_get_cipher_methods());


// ---------------------------------------------------------------------
// 3. ተለዋዋጮች መጀመሪያ ባዶ ይሆናሉ
// ---------------------------------------------------------------------
// HTML ክፍሉ እነዚህን ($token !== '' ...) ይፈትሻል። Form ገና ሳይላክ እንኳ መኖር
// አለባቸው፣ አለበለዚያ "Undefined variable" Warning ይመጣል።
$token    = '';   // የመጨረሻው Base64 token
$error    = '';   // የስህተት መልዕክት
$combined = '';   // IV + TAG + CIPHER (binary) - ለ Learning View
$parts    = [];   // Learning View ሰንጠረዥ መረጃ


// ---------------------------------------------------------------------
// 4. Form ከተላከ (POST) ብቻ ኮዱ ይሰራል
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // `??` = "null coalescing operator":
    //   $_POST['text'] ካለ ዋጋውን ይወስዳል፣ ከሌለ (ወይም null ከሆነ) '' (ባዶ) ይወስዳል።
    //   ያለዚህ isset() ን ተጠቅሞ ረጅም ኮድ መጻፍ ያስፈልግ ነበር።
    $plain_text = $_POST['text'] ?? '';

    // is_string(): አንድ attacker   text[]=a   ብሎ array ቢልክ trim() በ PHP 8 ላይ
    // Fatal Error ይሰጣል። ስለዚህ string መሆኑን ቀድመን እናረጋግጣለን።
    if (!is_string($plain_text)) {
        $plain_text = '';
    }

    if (trim($plain_text) === '') {

        $error = 'እባክዎ Message ያስገቡ!';

    } elseif (strlen($plain_text) > 5000) {

        // strlen() BYTES ይቆጥራል (ፊደል አይደለም)። አንድ የአማርኛ ፊደል = 3 byte (UTF-8)።
        $error = 'Message በጣም ረጅም ነው (ከ 5000 bytes በታች ይሁን)!';

    } else {

        // -------------------------------------------------------------
        // 5. IV (Initialization Vector)
        // -------------------------------------------------------------
        // random_bytes(n): ደህንነቱ የተጠበቀ n random BINARY bytes ይመልሳል።
        // ህግ: በእያንዳንዱ መመስጠር አዲስ IV! ተመሳሳይ KEY + ተመሳሳይ IV ደግመህ
        // ከተጠቀምክ GCM ደህንነቱን ሙሉ በሙሉ ያጣል።
        // IV ሚስጥር አይደለም፣ ከ token ጋር አብሮ ይላካል። ለዚህ ነው Refresh
        // ስታደርግ token የሚቀየረው (README.txt ክፍል 7 ተመልከት)።
        // (random_bytes random source ከሌለ ብቻ Exception ይወረውራል - በጣም ብርቅ ነው።)
        $iv = random_bytes($iv_length);

        // $tag መጀመሪያ ባዶ string ነው። ከዚህ በታች function ራሱ ይሞላዋል።
        $tag = '';

        // -------------------------------------------------------------
        // 6. openssl_encrypt()
        // -------------------------------------------------------------
        // openssl_encrypt($data, $cipher_algo, $passphrase, $options, $iv,
        //                 &$tag, $aad, $tag_length)
        //
        //   1  $data        = የምንመስጠው ግልጽ ጽሑፍ (plaintext)
        //   2  $cipher_algo = 'aes-256-gcm'
        //   3  $passphrase  = KEY (ስሙ passphrase ቢሆንም እዚህ 32 byte binary KEY ነው)
        //   4  $options     = OPENSSL_RAW_DATA -> ውጤቱን raw BINARY አድርግ።
        //                     (ካልጻፍክ ውጤቱ ራሱ base64 text ይሆናል፣ decrypt ደግሞ
        //                      ያንኑ ይጠብቃል - ሁለቱ ፋይሎች ተመሳሳይ flag መጠቀም አለባቸው።)
        //   5  $iv          = ያመነጨነው IV
        //   6  &$tag        = BY REFERENCE = "ውጤት መቀበያ" parameter።
        //                     function የራሱን ቅጂ አይሞላም፣ ያንተኑ $tag ይሞላል።
        //                     ልክ ባለፈው የተማርከው  function f(&$n)  ማለት ነው።
        //   7  $aad         = አማራጭ "Additional Authenticated Data" - እዚህ '' (ባዶ)።
        //   8  $tag_length  = የ Tag መጠን (16)
        //
        // RETURN: string (ciphertext) ወይም false (አልተሳካም)።
        // ከጥሪው በኋላ $tag 16 byte ይዟል (decrypt ሲደረግ ያስፈልጋል)።
        $cipher_text = openssl_encrypt(
            $plain_text,
            $cipher_algo,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            $tag_length
        );

        // `=== false` (strict) መጠቀም አለብህ። `!$cipher_text` ብትጽፍ አንድ ቀን
        // ውጤቱ "0" የሚል string ቢሆን እንደ ስህተት ይቆጠር ነበር (falsy ስለሆነ)።
        if ($cipher_text === false) {

            $error = 'Encryption failed!';

        } else {

            // -----------------------------------------------------------
            // 7. IV + TAG + CIPHER ማገናኘት
            // -----------------------------------------------------------
            // `.` = concatenation operator (string ማገናኛ)።
            // ለምን አብረን? decrypt ሶስቱንም ይፈልጋል። IV እና TAG ሚስጥር አይደሉም፤
            // ሚስጥሩ KEY ብቻ ነው።
            // ቅደም ተከተሉ  IV(12) -> TAG(16) -> CIPHER(የቀረው)  ነው። decrypt.php
            // በዚሁ ቅደም ተከተል ነው የሚቆርጠው - ከተቀየረ ሁሉም ይበላሻል።
            $combined = $iv . $tag . $cipher_text;

            // base64_encode(): binary bytes ወደ ሊታተሙ የሚችሉ ፊደላት (A-Z a-z 0-9 + / =)
            // ይቀይራል። ለምን? binary ን በ textarea/email/URL መላክ አይቻልም።
            // ውጤቱ ~33% ይረዝማል: ርዝመት = 4 * ceil(bytes / 3)።
            $token = base64_encode($combined);

            // Learning View ሰንጠረዥ መረጃ: [ስም, byte ብዛት, hex]
            // strlen() binary ላይ ትክክል ነው (bytes ይቆጥራል)።
            // bin2hex(): binary ን በ 16-ቁጥር ፊደላት ለማሳየት ይቀይራል።
            $parts[] = ['IV (12 bytes)',    strlen($iv),          bin2hex($iv)];
            $parts[] = ['TAG (16 bytes)',   strlen($tag),         bin2hex($tag)];
            $parts[] = ['CIPHERTEXT',       strlen($cipher_text), substr(bin2hex($cipher_text), 0, 64) . ' ...'];
        }
    }
}


// ---------------------------------------------------------------------
// TRY THIS - ለመለማመድ (ራስህ ሞክር)
// ---------------------------------------------------------------------
//  1. ተመሳሳይ Message ሁለት ጊዜ መስጥር -> ሁለቱ token የተለያዩ ናቸው (IV አዲስ ስለሆነ)።
//  2. አጭር Message (1 ፊደል) መስጥር -> CIPHERTEXT ስንት byte ነው? (ከ Message ጋር እኩል!)
//  3. አማርኛ ጻፍ -> CIPHERTEXT byte ከፊደል ብዛት 3 እጥፍ ነው። ለምን? (UTF-8)
//  4. Token ን ወደ decrypt.php ውሰድ -> ተመሳሳይ Message ይመለሳል?
//  5. በ decrypt.php ውስጥ KEY ን አንድ ፊደል ቀይር -> ምን ይሆናል?
//  6. OPENSSL_RAW_DATA ን ከዚህ ብቻ አውጣ -> decrypt ለምን ይወድቃል? (README ክፍል 4)
//  7. Option: ይህን ኮድ ወደ function ቀይር:
//        function encrypt_text(string $plain, string $key): string|false
//     (ምን ይመልሳል? ምን parameters ያስፈልጉታል? ራስህ ሞክር።)
// ተጨማሪ Options (CBC+HMAC, libsodium) እና ደህንነት: README.txt ክፍል 9-10
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encrypt Message</title>
</head>

<body>

    <h1>Encrypt Your Message</h1>

    <!-- ወደ ሌላው ገጽ የሚወስድ ማገናኛ። -->
    <p><a href="encrypt.php">Encrypt</a> | <a href="decrypt.php">Decrypt</a></p>

    <!-- Form ወደዚሁ ገጽ በ POST ይላካል (action ባዶ = ያለው URL)። -->
    <!-- name="text" ማለት PHP ውስጥ $_POST['text'] ነው። -->
    <form method="POST" action="">

        <label for="text">Enter your message:</label>

        <br><br>

        <textarea
            id="text"
            name="text"
            cols="40"
            rows="8"
            placeholder="Enter your text to encrypt..."
            required
        ></textarea>

        <br><br>

        <button type="submit" name="submit">Encrypt</button>

    </form>

    <!-- ስህተት ካለ ያሳያል። htmlspecialchars: ለ output ሁልጊዜ escape (XSS መከላከያ)። -->
    <?php if ($error !== ''): ?>

        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

    <?php endif; ?>

    <!-- መመስጠር ከተሳካ Token ያሳያል። -->
    <?php if ($token !== ''): ?>

        <h2>Encrypted Token</h2>

        <!-- Token ን ኮፒ አድርገህ ወደ decrypt.php ለጥፍ። -->
        <textarea cols="50" rows="6" readonly><?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?></textarea>

        <h2>Learning View - የ Token አካላት</h2>

        <!-- border="1" የ HTML attribute ነው (CSS አይደለም)። -->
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

        <!-- ድምር: 12 + 16 + CIPHER = binary bytes፣ ከዚያ Base64 ፊደላት ብዛት። -->
        <p>
            Total binary bytes: <?= strlen($combined) ?>
            |
            Base64 token length: <?= strlen($token) ?> characters
        </p>

    <?php endif; ?>

</body>
</html>
