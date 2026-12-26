/*<?php
mysqli_report(MYSQLI_REPORT_OFF);   // Exception ፈንታ classic error style

$conn = mysqli_connect('127.0.0.1', 'aminu', '');   // ⬅️ ትክክለኛ username + ባዶ password

if ($conn) {
    echo "✅ SUCCESS! Root login works with no password!";
} else {
    echo "❌ Failed: " . mysqli_connect_error();
}
?>
*/

<?php

mysqli_report(MYSQLI_REPORT_OFF);   // classic error handling (exception አትወርውር)

$conn = mysqli_connect('127.0.0.1', 'aminu','');   // skip-grant-tables ላይ ማንኛውም username ይሰራል

if (!$conn) {
    die('Connect failed: ' . mysqli_connect_error());
}

// ⚠️ ወሳኝ ቅደም ተከተል: FLUSH PRIVILEGES መጀመሪያ (ይሄ "trick" ነው)
mysqli_query($conn, "FLUSH PRIVILEGES");

// Root እንደገና ፍጠር (ቀድሞ ቢኖርም ባይኖርም ችግር እንዳይፈጥር DROP IF EXISTS መጀመሪያ)
mysqli_query($conn, "DROP USER IF EXISTS 'root'@'localhost'");
mysqli_query($conn, "DROP USER IF EXISTS 'root'@'127.0.0.1'");

mysqli_query($conn, "CREATE USER 'root'@'localhost' IDENTIFIED BY 'root'");
mysqli_query($conn, "CREATE USER 'root'@'127.0.0.1' IDENTIFIED BY 'root'");

mysqli_query($conn, "GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION");
mysqli_query($conn, "GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION");

mysqli_query($conn, "FLUSH PRIVILEGES");

echo "✅ Root user restored with no password!";
?>
/*
-- Recreate root user for local connections without password
CREATE USER IF NOT EXISTS 'root'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION;

CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;

-- Recreate your 'aminu' user without password
CREATE USER IF NOT EXISTS 'aminu'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON *.* TO 'aminu'@'localhost' WITH GRANT OPTION;

CREATE USER IF NOT EXISTS 'aminu'@'127.0.0.1' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON *.* TO 'aminu'@'127.0.0.1' WITH GRANT OPTION;

-- Apply changes immediately
FLUSH PRIVILEGES;
*/

