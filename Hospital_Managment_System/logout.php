<?php
session_start();
unset($_SESSION['admin']);
unset($_SESSION['admin_id']);
session_destroy();
header('location:admin.php');
exit();
