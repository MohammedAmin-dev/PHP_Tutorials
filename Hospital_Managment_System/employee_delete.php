<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

if (!isset($_GET['deleteid']) || !ctype_digit((string)$_GET['deleteid'])) {
    header('location:employees.php');
    exit();
}

$id = (int)$_GET['deleteid'];

$sql  = "DELETE FROM Employees WHERE E_Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
$conn->close();

header('Refresh:1; url=employees.php');
exit('<h1 style="text-align:center;font-family:Georgia;">Deleted Sucssesfully!</h1>');
