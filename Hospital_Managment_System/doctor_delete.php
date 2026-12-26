<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['deleteid']) || !ctype_digit((string)$_GET['deleteid'])) {
    header('location:doctors.php');
    exit();
}

$id = (int)$_GET['deleteid'];

$sql  = "DELETE FROM Doctors WHERE D_Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
$conn->close();

header('Refresh:1; url=doctors.php');
exit('<h1 style="text-align:center;font-family:Georgia;">Deleted Sucssesfully!</h1>');
