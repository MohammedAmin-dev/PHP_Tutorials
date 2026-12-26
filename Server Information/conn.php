<?php
// ==========================================================
// conn.php - PDO Connection (empty template)
// ==========================================================
// ራስህ ሙላው: host, dbname, username, password
// ይሄ ፋይል ለዚህ lesson (superglobals) አያስፈልግም
// ግን ወደፊት database ጋር ማገናኘት ስትፈልግ ተዘጋጅቷል

$dsn = "mysql:host=127.0.0.1;dbname=YOUR_DB_NAME;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection Failled! " . $e->getMessage());
}
?>
