==========================================================================
 Cyber_Security  -  README
 Encrypt vs Decrypt  (AES-256-GCM)          HTML + PHP only
==========================================================================

 ማሳሰቢያ: ይህ ፋይል የተዘጋጀበት ቦታ PHP ስለሌለ ኮዱ በጥንቃቄ ተነቦ ተፈትሿል እንጂ በ
 PHP አልተሰራም። የ Token አወቃቀርና ቁጥሮች (ክፍል 5) ግን በ AES-256-GCM
 (Python cryptography library) ተረጋግጠዋል። ስህተት ካገኘህ ንገረኝ።

 ክፍሎች:
   1. ፋይሎች እና አጠቃቀም
   2. ዋናው ሀሳብ: Encryption vs Hashing
   3. ፍሰቱ (ሁለቱ ፋይሎች እንዴት ይገናኛሉ)
   4. openssl_encrypt vs openssl_decrypt   <-- ዋናው ክፍል
   5. የ Token አወቃቀር + የተሰራ ምሳሌ (በትክክለኛ ቁጥሮች)
   6. ተዛማጅ functions ማጠቃለያ
   7. "Refresh ሲደረግ token ለምን ይቀየራል?" (ጥያቄህ)
   8. የተለመዱ ስህተቶች + Debug ዝርዝር
   9. Options: ሌሎች መንገዶች (CBC+HMAC, libsodium)
  10. ደህንነት ማስታወሻ (ሐቀኛ ማብራሪያ)
  11. ለመለማመድ: ከቀላል ወደ ከባድ
  12. ቃላት መዝገበ ቃላት (Glossary)


==========================================================================
 1. ፋይሎች እና አጠቃቀም
==========================================================================

  encrypt.php  : Message ጻፍ  ->  Encrypted Token ተቀበል
  decrypt.php  : Token ለጥፍ   ->  ዋናው Message ተቀበል
  README.txt   : ይህ ማብራሪያ

  እንዴት ትሞክራለህ:
    1. ፎልደሩን (Cyber_Security) ወደ htdocs አስቀምጥ።
    2. encrypt.php ን በ browser ክፈት -> Message ጻፍ -> Encrypt ተጫን።
    3. Token ን ኮፒ አድርግ።
    4. decrypt.php ን ክፈት -> Token ለጥፍ -> Decrypt ተጫን።

  የሚያስፈልጉ ነገሮች:
    * PHP 7.1 ወይም ከዚያ በላይ  (GCM + $tag parameter ከ PHP 7.1 ጀምሮ ነው)
    * OpenSSL extension  ->  ለመፈተሽ:  var_dump(extension_loaded('openssl'));
    * የ school lab XAMPP ቆየት ያለ PHP ከሆነ መጀመሪያ phpversion() ን አትም!


==========================================================================
 2. ዋናው ሀሳብ: Encryption vs Hashing
==========================================================================

                    Encryption (ዛሬ)              Hashing (ባለፈው ተምረሃል)
  አቅጣጫ            ሁለት አቅጣጫ (መመለስ ይቻላል)    አንድ አቅጣጫ (መመለስ አይቻልም)
  KEY ያስፈልጋል?     አዎ                            የለም (salt ብቻ)
  ለምን?             ዳታውን መልሶ ማንበብ ሲያስፈልግ      password ማረጋገጥ ብቻ ሲሆን
  PHP functions     openssl_encrypt/decrypt        password_hash/password_verify
  ምሳሌ              ስልክ ቁጥር፣ የግል መልዕክት        የተጠቃሚ password

  ወርቃማ ህግ:  Password ን ፈጽሞ አትመስጥር (encrypt)  ->  በ password_hash() ሰውር።
              መልሶ ማንበብ የማያስፈልግህን ነገር መመለስ እንዳይቻል አድርግ።

  "Symmetric" ማለት: መመስጠሪያውና መፍቻው ተመሳሳይ KEY ነው።


==========================================================================
 3. ፍሰቱ
==========================================================================

   ENCRYPT (encrypt.php)                 DECRYPT (decrypt.php)
   ---------------------                 ---------------------
   plaintext                             token  (text)
     |  random_bytes(12)  = IV             |  base64_decode($t, true)
     |  openssl_encrypt(...)               v
     v                                   binary
   ciphertext  +  $tag                     |  substr()  x 3
     |  $iv . $tag . $cipher               v
     v                                   IV  |  TAG  |  CIPHER
   binary                                  |  openssl_decrypt(...)
     |  base64_encode                      v
     v                                   plaintext   (ወይም false)
   token  (text)

   ህግ: Decrypt = Encrypt ተገልብጦ። ደረጃዎቹ በተቃራኒ ቅደም ተከተል፣ ተመሳሳይ KEY።


==========================================================================
 4. openssl_encrypt  vs  openssl_decrypt           <-- ዋናው ክፍል
==========================================================================

 ---- 4.1  Signatures (ሁለቱን ጎን ለጎን ተመልከት) -------------------------

   string|false  openssl_encrypt(
       string   $data,            // plaintext (ግልጽ ጽሑፍ)
       string   $cipher_algo,     // 'aes-256-gcm'
       string   $passphrase,      // KEY
       int      $options = 0,     // OPENSSL_RAW_DATA
       string   $iv = "",
       &$tag = null,              // <-- BY REFERENCE   (ውጤት: function ይሞላዋል)
       string   $aad = "",
       int      $tag_length = 16
   )

   string|false  openssl_decrypt(
       string   $data,            // ciphertext (CIPHER ክፍል ብቻ)
       string   $cipher_algo,     // 'aes-256-gcm'
       string   $passphrase,      // KEY
       int      $options = 0,     // OPENSSL_RAW_DATA
       string   $iv = "",
       ?string  $tag = null,      // <-- BY VALUE       (ግብዓት: ራስህ ትሰጠዋለህ)
       string   $aad = ""
   )                              // $tag_length የለም!

 ---- 4.2  Parameter-በ-Parameter ሰንጠረዥ ---------------------------------

   #  Parameter     encrypt ውስጥ              decrypt ውስጥ            ተመሳሳይ?
   -- ------------- ------------------------- ------------------------ ---------
   1  $data         plaintext (ግልጽ)           ciphertext (ብቻ)         አይ!
   2  $cipher_algo  'aes-256-gcm'              'aes-256-gcm'            አዎ
   3  $passphrase   KEY                        KEY                      አዎ
   4  $options      OPENSSL_RAW_DATA           OPENSSL_RAW_DATA         አዎ
   5  $iv           አዲስ random_bytes(12)       ከ token የተቆረጠ          ዋጋው አዎ
   6  $tag          &$tag  OUTPUT (ይሞላል)      $tag   INPUT (ትሰጣለህ)    ዋጋው አዎ
   7  $aad          አማራጭ ('' ወይም ዳታ)        አማራጭ (ተመሳሳይ)          አዎ
   8  $tag_length   አለ (16)                    የለም                     --

 ---- 4.3  5 ዋና ልዩነቶች -------------------------------------------------

   (1) $data ትርጉም የተለየ ነው
       encrypt($data)  = ግልጽ ጽሑፍ ይገባል።
       decrypt($data)  = የተመሰጠረው CIPHER ብቻ ይገባል (IV እና TAG ን አውጥተህ!)።
       Token ሙሉውን ወደ decrypt $data ብትሰጥ -> false ይሆናል።

   (2) $tag አቅጣጫው ተገልብጧል   (በጣም አስፈላጊው ልዩነት)
       encrypt:  &$tag  ->  BY REFERENCE  ->  function ያንተኑ variable ይሞላል።
       decrypt:   $tag  ->  BY VALUE      ->  ያንተን ዋጋ ይነበባል።

       ባለፈው የተማርከው "call by reference":

           function addOne(&$n) { $n++; }     // & = reference
           $x = 1;
           addOne($x);
           echo $x;                           // 2   (ያንተ $x ተቀየረ)

       openssl_encrypt ውስጥም ተመሳሳይ ነው:
           $tag = '';                         // መጀመሪያ ባዶ variable ፍጠር
           openssl_encrypt(..., $iv, $tag);   // function $tag ን ይሞላል
           // አሁን $tag ውስጥ 16 byte አለ  (return value አይደለም!)

       ስለዚህ openssl_encrypt  ሁለት ውጤት  ይሰጣል:
           return value  ->  ciphertext
           $tag          ->  በ reference በኩል (ሁለተኛ ውጤት)

   (3) $iv የት ይመጣል?
       encrypt:  አንተ ታመነጫለህ  (random_bytes) - ሁልጊዜ አዲስ።
       decrypt:  ከ token ውስጥ ትቆርጠዋለህ (substr) - ያኔ የተመነጨው ተመሳሳይ ዋጋ።

   (4) $tag_length encrypt ላይ ብቻ አለ
       ርዝመቱን የምትወስነው በሚመሰጥርበት ጊዜ ነው። decrypt ርዝመቱን ከ $tag
       string ራሱ ያውቀዋል።

   (5) Return value ትርጉም
       encrypt: false = ማመስጠር አልተቻለም (ብርቅ: ልክ ያልሆነ algorithm ስም ወዘተ)።
       decrypt: false = ማረጋገጥ አልተሳካም (ብዙ ጊዜ ይከሰታል - ከታች ተመልከት)።
       => በ decrypt ላይ false ማየት የተለመደ ነው፤ ሁልጊዜ መፈተሽ አለብህ።

 ---- 4.4  Return Values ----------------------------------------------------

   ጥሪ      ሁኔታ                         ይመልሳል
   -------- ----------------------------- ---------------------------------
   encrypt  OPENSSL_RAW_DATA ጋር          raw BINARY string (ሊታተም አይችልም)
                                         GCM ላይ ርዝመቱ = plaintext bytes
   encrypt  OPENSSL_RAW_DATA ሳይኖር        Base64 TEXT string  (4*ceil(n/3))
   encrypt  አልተሳካም                      false  (+ Warning)
   decrypt  ሁሉም ነገር ትክክል              ዋናው plaintext (byte-በ-byte ተመሳሳይ)
   decrypt  KEY / IV / TAG / CIPHER ስህተት false
   decrypt  $options ልዩነት                false
   decrypt  Token ተቀይሯል                 false  (GCM ይይዘዋል)

   ዓይነቱ: ሁለቱም  string|false  ናቸው  ("false" bool ነው፣ string አይደለም)።

   ለምን `=== false` (strict)?  በ PHP ውስጥ እነዚህ ሁሉ falsy ናቸው:

       "0"   ""   0   null   false   []

   ትክክለኛው decrypt የተደረገ Message  "0"  ሊሆን ይችላል:

       $r = "0";                    // ትክክለኛ ዋናው Message
       if (!$r)           { ... }   // TRUE ይሆናል  -> ስህተት ነው (ትክክሉን እንደ ውድቀት)
       if ($r === false)  { ... }   // FALSE ይሆናል -> ትክክል

   ለዚህ ነው decrypt.php ውስጥ ስኬቱን በ $success (bool) የያዝነው።

 ---- 4.5  decrypt false የሚመልስባቸው ምክንያቶች (Debug ዝርዝር) -----------

     [ ] KEY ተለይቷል (አንድ ፊደል እንኳ)
     [ ] $options ተለይቷል (አንዱ ጋር RAW_DATA የለም)
     [ ] $iv ልክ አይደለም (የተሳሳተ ቦታ ተቆርጧል)
     [ ] $tag ልክ አይደለም ወይም ባዶ ነው
     [ ] Token ተቀይሯል ወይም ተቆርጧል (ኮፒ ሲደረግ ተጎድቷል)
     [ ] በሌላ KEY የተመሰጠረ Token ነው
     [ ] $cipher_algo ስም ልክ አይደለም
     [ ] $aad  encrypt እና decrypt ላይ ተለያይቷል

   GCM ጥቅሙ: ውጤቱ  "ትክክለኛ Message"  ወይም  "false"  ብቻ ነው።
   CBC mode (ክፍል 9) ላይ ግን የተሳሳተ KEY አንዳንዴ ትርጉም የሌለው የተበላሸ ጽሑፍ
   ይመልሳል፤ ለዚህ ነው CBC ከ HMAC ጋር የሚጣመረው።


==========================================================================
 5. የ Token አወቃቀር + የተሰራ ምሳሌ
==========================================================================

   byte:    0               12                  28                  መጨረሻ
            |---- IV (12) ---|----- TAG (16) -----|---- CIPHERTEXT ----|

   substr($decoded, 0, 12)      -> IV          (offset 0,  length 12)
   substr($decoded, 12, 16)     -> TAG         (offset 12, length 16)
   substr($decoded, 28)         -> CIPHERTEXT  (offset 28, እስከ መጨረሻ)

   ዝቅተኛ ርዝመት = 12 + 16 + 1 = 29 bytes  (ለዚህ ነው decrypt.php ውስጥ ፍተሻው)።

 ---- የተሰራ ምሳሌ (ትክክለኛ ቁጥሮች) -------------------------------------

   KEY      = hash('sha256', 'My_First_Private_Key', true)    (32 bytes)
   Message  = "Hello Aminu, I want You To Come"               (31 bytes)

   IV       (12 bytes) = a1b2c3d4e5f60718293a4b5c
   TAG      (16 bytes) = da8732ee3a3ee05b75b498b34b0f7c24
   CIPHER   (31 bytes) = 59e12bbac46febacef5189931b52acdba5a7b8f19ca49d0e513fcadb1e2fe7

   ድምር binary    = 12 + 16 + 31 = 59 bytes
   Base64 ፊደላት   = 4 * ceil(59 / 3) = 4 * 20 = 80  (59 mod 3 = 2 -> አንድ "=" መጨረሻ ላይ)

   Token (ይህን ወደ decrypt.php ለጥፍ):

   obLD1OX2BxgpOktc2ocy7jo+4Ft1tJizSw98JFnhK7rEb+us71GJkxtSrNulp7jxnKSdDlE/ytseL+c=

   * ይህ ናሙና ለማሳያ ብቻ የተወሰነ IV ተጠቅሟል። በእውነተኛ ኮድ IV ሁልጊዜ አዲስ
     random ነው - ተመሳሳይ IV ከ ተመሳሳይ KEY ጋር ፈጽሞ አትደግም!
   * decrypt.php ውስጥ የ KEY መስመር ከላይ ካለው ጋር ተመሳሳይ ሲሆን ብቻ ይፈታል።
     ካልፈታ KEY መስመርህን አወዳድር።
   * ልምምድ: Token ላይ አንድ ፊደል ቀይርና ምን እንደሚሆን እይ።


==========================================================================
 6. ተዛማጅ functions ማጠቃለያ
==========================================================================

   function                  parameters              ይመልሳል
   ------------------------- ----------------------- ------------------------
   hash($algo,$data,$bin)    'sha256', passphrase,   32 raw bytes ($bin=true)
                             true/false              ወይም 64 hex ፊደላት (false)
   random_bytes($n)          ብዛት                    n random BINARY bytes
                                                     (ብርቅ: Exception ይወረውራል)
   base64_encode($bin)       binary                  Base64 text
   base64_decode($s,$strict) text, true               binary ወይም false (strict)
   bin2hex($bin)             binary                  hex text (ለማየት)
   hex2bin($hex)             hex text                binary
   strlen($s)                string                  BYTES ብዛት
   substr($s,$off,$len)      string, offset, ርዝመት    ቁራጭ (binary-safe)
   openssl_cipher_iv_length  'aes-256-gcm'           IV ርዝመት (12)
   openssl_get_cipher_methods()  -                   ያሉ algorithms ዝርዝር
   openssl_error_string()    -                       የመጨረሻ OpenSSL ስህተት ወይም false
   is_string($v)             ማንኛውም ዋጋ              true/false
   trim($s)                  string                  ጫፎቹ ያለ ባዶ ቦታ string
   $a ?? $b                  operator                $a ካለ $a፣ ከሌለ $b
   htmlspecialchars($s,...)  string, flags, charset  ለ HTML የተጠበቀ string
   nl2br($s)                 string                  \n -> <br> (htmlspecialchars በኋላ!)

   ማስታወሻ: binary ላይ strlen/substr ተጠቀም (bytes)፤ mb_strlen/mb_substr
   ለ text ነው (ፊደላት) - binary ላይ ስህተት ይሰጣሉ።


==========================================================================
 7. "Refresh ሲደረግ token ለምን ይቀየራል? Decrypt እንዴት ያውቀዋል?"
==========================================================================

   ጥያቄህ (ከልምምድህ): "Refresh ሳደርግ encrypted text ይቀየራል፣ ታዲያ ተመሳሳይ
   Message መሆኑን እንዴት ያውቃል?"

   መልስ በ 3 ነጥብ:

   1. ሁልጊዜ አዲስ IV ይመነጫል (random_bytes) -> ተመሳሳይ Message + ተመሳሳይ KEY
      ቢሆንም ውጤቱ ሙሉ በሙሉ የተለየ ይሆናል። ይህ ሆን ተብሎ የተሰራ ጥሩ ባህሪ ነው፤
      አንድ ሰው ሁለት token ቢያይ "ተመሳሳይ Message ነው" ብሎ ማወቅ አይችልም።

   2. Decrypt "Message ን አያውቅም"። ይህን ብቻ ነው የሚያደርገው:
        KEY (ፋይሉ ውስጥ)  +  IV እና TAG (ከ token ውስጥ የተቆረጡ)  +  CIPHER
      ሶስቱ ትክክል ከሆኑ ዋናው Message ይወጣል።

   3. IV ሚስጥር አይደለም! ለዚህ ነው ከ token ጋር ተጣብቆ የሚላከው። ሚስጥሩ
      KEY ብቻ ነው።

   ምሳሌ (ሀሳቡ):
       Message "Hi" + KEY + IV #1  ->  token A
       Message "Hi" + KEY + IV #2  ->  token B     (A እና B ይለያያሉ)
       decrypt(A)  ->  "Hi"        decrypt(B)  ->  "Hi"      (ሁለቱም ትክክል)


==========================================================================
 8. የተለመዱ ስህተቶች + Debug ዝርዝር
==========================================================================

   1. ሁለቱ ፋይሎች የተለያየ KEY ይዘዋል
      (ባለፈው ልምምድህ 'My_Private_key_2019' እና 'My_First_Private_Key' ሁለት
       የተለያዩ KEY ነበሩ - ሁለቱ ፋይሎች አብረው እንዲሰሩ ተመሳሳይ መሆን አለባቸው።)

   2. hash() ላይ `true` መርሳት
      ከዚያ KEY = 64 hex ፊደላት ይሆናል። OpenSSL የመጀመሪያውን 32 ፊደላት ብቻ
      ይወስዳል -> በዝምታ ይሰራል፣ ግን ጥንካሬው በግማሽ ይቀንሳል (ሁለቱ ፋይሎች
      ስለሚስማሙ ስህተቱ አይታይም)።

   3. IV ን ደግሞ መጠቀም ወይም ቋሚ IV መጻፍ (GCM ደህንነት ሙሉ በሙሉ ይጠፋል)።

   4. $options አንዱ ጋር ብቻ መጻፍ (ሁለቱም ተመሳሳይ መሆን አለባቸው)።

   5. Token ን በ URL (GET) መላክ
      Base64 ውስጥ "+" አለ፤ በ URL ውስጥ "+" ወደ ባዶ ቦታ (space) ይቀየራል
      -> token ይበላሻል። ለዚህ ነው POST የምንጠቀመው (ወይም urlencode)።

   6. ኮፒ ሲደረግ መጨረሻ ላይ ያለው "=" ወይም ፊደል መጥፋት።

   7. binary ላይ mb_strlen / mb_substr መጠቀም (strlen / substr ይጠቀሙ)።

   8. `if (!$decrypted)` መጻፍ (ትክክል: `=== false`)።

   9. የተፈታውን Message ያለ htmlspecialchars ማሳየት (XSS)።

  10. KEY ን በ GitHub ወይም public folder ውስጥ መጣል።

   Debug ዘዴዎች:
     * strlen($decoded)  ->  ቢያንስ 29 ነው?
     * bin2hex(...)      ->  IV/TAG/CIPHER ን በዓይን አወዳድር (Learning View ይህን ያደርጋል)
     * while ($m = openssl_error_string()) { echo $m; }   ->  OpenSSL ስህተት ጽሑፍ
     * ተመሳሳይ ፋይል ውስጥ encrypt+decrypt በአንድ ጊዜ ሞክር (ባለፈው ልምምድህ እንዳደረግከው)
       -> ይሰራል ከሆነ ችግሩ በ ሁለቱ ፋይሎች መካከል ነው (KEY/ኮፒ)።


==========================================================================
 9. Options: ሌሎች መንገዶች
==========================================================================

   Option A  AES-256-GCM  (ይህ ፋይል)          <-- ለመማር የሚመከር
             * አንድ function: ሚስጥርም ያደርጋል፣ መቀየሩንም ይይዛል (TAG)
             * IV = 12 bytes

   Option B  AES-256-CBC + HMAC                (የቆየ ዘይቤ)
             * IV = 16 bytes፣ openssl_encrypt ላይ $tag የለም (5 parameters ብቻ)
             * የተቀየረ መሆኑን ለመያዝ HMAC ራስህ መጨመር አለብህ

       $iv    = random_bytes(16);
       $ct    = openssl_encrypt($msg, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
       $mac   = hash_hmac('sha256', $iv . $ct, $key, true);        // 32 bytes
       $token = base64_encode($iv . $mac . $ct);
       // decrypt: IV(16) | MAC(32) | CT  ቁረጥ -> MAC ን እንደገና አስላ ->
       //   hash_equals($mac, $mac2) ከሆነ ብቻ openssl_decrypt አድርግ።
       // (በእውነተኛ ኮድ ለ encryption እና ለ HMAC የተለያዩ KEY ተጠቀም።)

   Option C  libsodium  (ለመጠቀም ቀላሉ፣ ለመሳሳት ከባዱ)
             * ለመፈተሽ: var_dump(extension_loaded('sodium'));  (PHP 7.2+)
             * IV (nonce) = 24 bytes፣ ውጤቱ MAC ይዟል፣ $tag parameter የለም

       $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);   // 24
       $ct    = sodium_crypto_secretbox($msg, $nonce, $key);        // key = 32 bytes
       $token = base64_encode($nonce . $ct);
       // decrypt:
       $bin   = base64_decode($token, true);
       $nonce = substr($bin, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
       $ct    = substr($bin, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
       $plain = sodium_crypto_secretbox_open($ct, $nonce, $key);    // false ወይም string

   Option D  በ password ላይ የተመሰረተ KEY
             * hash('sha256', ...) ፈንታ  hash_pbkdf2('sha256', $pass, $salt, 100000, 32, true)
             * $salt = random_bytes(16)  ከ token ጋር ይቀመጣል (ሚስጥር አይደለም)።

   ማነፃፀሪያ:
                     Option A (GCM)   Option B (CBC+HMAC)   Option C (sodium)
   የስህተት መያዣ       TAG (አብሮ)       HMAC (ራስህ)           MAC (አብሮ)
   ለመሳሳት ቀላልነት     መካከለኛ         ከባድ (ቅደም ተከተል)      ከሁሉም ከባድ
   መሰረታዊ ተግባር      openssl_*       openssl_* + hash_hmac  sodium_*
   ለዚህ ልምምድ        ምርጥ              ለማነፃፀር                ለወደፊት


==========================================================================
 10. ደህንነት ማስታወሻ (ሐቀኛ ማብራሪያ)
==========================================================================

   ይህ ኮድ ለመማሪያ ነው። በእውነተኛ project ከመጠቀምህ በፊት:

   * KEY በ source code ውስጥ መጻፍ አደገኛ ነው። ከ web folder ውጭ ያለ ፋይል ወይም
     getenv() ተጠቀም። KEY ከ database ጋር አብሮ አይቀመጥ (DB ቢሰረቅ ሁለቱም ይሰረቃሉ)።
   * sha256(passphrase) ደካማ passphrase ን አያጠነክርም (ፈጣን ስለሆነ ሊገመት ይችላል)።
     ለሰው-ለተጻፈ password  hash_pbkdf2  ወይም  random_bytes(32)  ተጠቀም።
   * Password ን ፈጽሞ አትመስጥር -> password_hash() ተጠቀም (ክፍል 2)።
   * የራስህን encryption algorithm አትፍጠር። የተፈተኑትን (AES-GCM, sodium) ብቻ ተጠቀም።
   * GCM ከ random 12-byte IV ጋር: በአንድ KEY ብዙ ቢሆንም (~4 ቢሊዮን መልዕክት ገደብ)
     ደህና ነው፤ ከዚያ በላይ KEY ን ቀይር።
   * Encryption የ Message ርዝመትን አይደብቅም።
   * ይህ PHP ኮድ ኔትወርክ ላይ ያለውን ዳታ አይጠብቅም -> HTTPS ያስፈልጋል።

   በ project ውስጥ ተግባራዊ አጠቃቀም (ሀሳብ):
     ስልክ ቁጥር ወይም የግል መረጃ በ DB ውስጥ ተመስጥሮ ማስቀመጥ። ነገር ግን:
       - በ VARCHAR(255) ወይም TEXT ማስቀመጥ (token ከ ዳታው ይረዝማል)
       - በዚያ column ላይ UNIQUE ወይም LIKE ፍለጋ አይሰራም (ሁልጊዜ የተለየ token ነው)


==========================================================================
 11. ለመለማመድ: ከቀላል ወደ ከባድ
==========================================================================

   Level 1   ሁለቱን ፋይሎች አስኪድ፣ Token ን ከ encrypt ወደ decrypt ውሰድ።
   Level 2   Learning View ን አንብብ: IV/TAG/CIPHER ስንት byte ነው? ለምን?
   Level 3   ተመሳሳይ Message ሁለት ጊዜ መስጥር: ለምን የተለየ token?
   Level 4   ሆን ብለህ ስበር: Token ን ቀይር፣ KEY ን ቀይር፣ RAW_DATA ን አንድ ጎን አውጣ።
             ለእያንዳንዱ የትኛው ስህተት መልዕክት እንደሚመጣ ተንብይ፣ ከዚያ አረጋግጥ።
   Level 5   አማርኛ Message መስጥር: CIPHER byte ከፊደል ብዛት ለምን ይበልጣል? (UTF-8)
   Level 6   ሁለቱን ወደ functions ቀይር (መልሱን ራስህ ፃፍ):
                 encrypt_text(string $plain, string $key): string|false
                 decrypt_text(string $token, string $key): string|false
             ጥያቄዎች: ምን ይመልሳሉ? ስህተት ሲኖር die() ወይስ false? ለምን?
   Level 7   $aad ተጠቀም: Token ን ከአንድ user id ጋር እሰር (aad = "user:5")።
             decrypt ላይ aad ሲለይ ምን ይሆናል?
   Level 8   class Crypto  ፍጠር (private $key, public encrypt(), decrypt())።
             ባለፈው የተማርከውን visibility ተጠቀም: KEY ለምን private መሆን አለበት?
   Level 9   Option B (CBC+HMAC) እና Option C (sodium) ን ጻፍና አነፃፅር።
   Level 10  hash_pbkdf2 ተጠቅመህ KEY ከ password አመንጭ (salt ከ token ጋር ተቀመጥ)።


==========================================================================
 12. Glossary (ቃላት)
==========================================================================

   plaintext      ግልጽ ጽሑፍ (ያልተመሰጠረ)
   ciphertext     የተመሰጠረው ውጤት
   KEY            ሚስጥራዊ ቁልፍ (ብቻ ይህ ሚስጥር ነው)
   IV / nonce     ለእያንዳንዱ መመስጠር የሚለወጥ ቁጥር (ሚስጥር አይደለም፣ መደገም የለበትም)
   TAG            Authentication Tag: መልዕክቱ እንዳልተቀየረ የሚያረጋግጥ 16 byte
   AAD            Additional Authenticated Data: ሳይመሰጠር የሚረጋገጥ ተጨማሪ ዳታ
   AES            Advanced Encryption Standard
   GCM            Galois/Counter Mode (ሚስጥር + ማረጋገጫ በአንድ)
   symmetric      መመስጠሪያና መፍቻ ተመሳሳይ KEY
   binary / raw   ሊታተሙ የማይችሉ bytes
   Base64         binary ን ወደ ሊታተሙ ፊደላት መቀየሪያ
   by reference   function የአንተኑ variable ሲቀይር (&)
   by value       function ቅጂ ሲጠቀም
   strict (===)   ዋጋውም ዓይነቱም እኩል መሆን
   KDF            Key Derivation Function (ከ password KEY ማመንጫ)

==========================================================================
