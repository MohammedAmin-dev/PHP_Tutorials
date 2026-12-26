<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['deleteid']) || !ctype_digit((string)$_GET['deleteid'])) {
    header('location:admins.php');
    exit();
}

$id = (int)$_GET['deleteid'];

// Safety rule #1: an admin cannot delete their own account this way
if ($id === (int)$_SESSION['admin_id']) {
    exit('<h1 style="text-align:center;font-family:Georgia;">You Cannot Delete Your Own Account!</h1>');
}

// Safety rule #2: never allow deleting the last remaining admin,
// or nobody would be able to log in anymore
$count = $conn->query("SELECT COUNT(*) AS total FROM Admins")->fetch_assoc()['total'];
if ($count <= 1) {
    exit('<h1 style="text-align:center;font-family:Georgia;">Cannot Delete the Last Remaining Admin!</h1>');
}

$sql  = "DELETE FROM Admins WHERE Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
$conn->close();

header('Refresh:1; url=admins.php');
exit('<h1 style="text-align:center;font-family:Georgia;">Deleted Sucssesfully!</h1>');
