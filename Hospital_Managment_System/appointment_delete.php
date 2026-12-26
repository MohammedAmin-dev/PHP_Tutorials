<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['regdate']) || trim($_GET['regdate']) === '') {
    header('location:appointments.php');
    exit();
}

$regdate = trim($_GET['regdate']);

$sql  = "DELETE FROM Appointments WHERE Reg_Date=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $regdate);
$stmt->execute();
$stmt->close();
$conn->close();

header('Refresh:1; url=appointments.php');
exit('<h1 style="text-align:center;font-family:Georgia;">Deleted Sucssesfully!</h1>');
