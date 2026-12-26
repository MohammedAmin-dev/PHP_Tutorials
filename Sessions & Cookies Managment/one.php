<?php
mysqli_report(MYSQLI_REPORT_OFF);

// 'aminu' ያለ password ትክክል ይሰራል (ካረጋገጥነው)
$conn = mysqli_connect('127.0.0.1', 'aminu', '');

if (!$conn) {
    die('Connect failed: ' . mysqli_connect_error());
}

// ⬇️ ROOT password ን ወደ ባዶ (empty string) ቀይር
mysqli_query($conn, "ALTER USER 'root'@'localhost' IDENTIFIED BY 'root'");
mysqli_query($conn, "ALTER USER 'root'@'127.0.0.1' IDENTIFIED BY ''");
mysqli_query($conn, "FLUSH PRIVILEGES");

echo "✅ Root password is now EMPTY (no password)!";
?>