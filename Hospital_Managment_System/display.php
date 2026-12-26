<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .box a{ display:block; margin: 10px auto; }
    </style>
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
</nav>

<div class="card box">
    <h2>Welcome Back, 👋 <?php echo htmlspecialchars($_SESSION['admin']); ?></h2>
    <h3>What Would You Like To Visit?</h3>

    <a class="btn btn-block" href="patients.php">Patients</a>
    <a class="btn btn-block" href="doctors.php">Doctors</a>
    <a class="btn btn-block" href="admins.php">Admins</a>
    <a class="btn btn-block" href="appointments.php">Appointments</a>
    <a class="btn btn-block" href="employees.php">Employees</a>
</div>

<footer>&copy; 2026 Powered By Aminu</footer>

</body>
</html>
