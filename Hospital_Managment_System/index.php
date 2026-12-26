<?php
include('conn.php');

if (isset($_POST['staff'])) {
    header('location:preg.php');
    exit();
}
if (isset($_POST['admin'])) {
    header('location:admin.php');
    exit();
}

$sucssess = "";
$error    = "";

if (isset($_POST['submit'])) {

    $cno  = trim($_POST['cno']);
    $name = trim($_POST['name']);
    $spe  = trim($_POST['spe']);
    $desc = trim($_POST['description']);

    if (!empty($name) && !empty($desc)) {

        if ($cno === '' || ctype_digit($cno)) {

            // Appointments.P_CardNo is UNIQUE in the database, so a
            // card no can only have one open appointment at a time.
            // A walk-in with no card no is stored as NULL instead,
            // because MySQL allows more than one NULL in a UNIQUE
            // column (but not more than one identical value).
            $cno_val = ($cno === '') ? null : $cno;

            $can_insert = true;
            if ($cno_val !== null) {
                $dup = $conn->prepare("SELECT P_CardNo FROM Appointments WHERE P_CardNo=?");
                $dup->bind_param('s', $cno_val);
                $dup->execute();
                $can_insert = ($dup->get_result()->num_rows == 0);
            }

            if ($can_insert) {

                $sql = "INSERT INTO Appointments (P_CardNo, P_Name, Specialities, Description)
                        VALUES (?,?,?,?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ssss', $cno_val, $name, $spe, $desc);
                $stmt->execute();
                $stmt->close();

                $sucssess = 'Your Appointment Request is Submitted Sucssesfully✅';

            } else {
                $error = "This Card No ($cno) Already Has a Pending Appointment Request!";
            }

        } else {
            $error = 'Card No Must Contain Numbers Only!';
        }

    } else {
        $error = 'Full Name and Description Are Required! (Card No is optional)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .news{ background: var(--blue-light); min-height: 40vh; text-align: center; padding: 30px 10px; }
    </style>
</head>
<body>

<nav class="nav">
    <a href="#">Home</a>
    <a href="#news">News</a>
    <a href="#appointment">Appointment</a>
</nav>

<h1 class="page-title">Welcome to Dessei General Hospital</h1>

<div class="card">
    <h2>Staff Page</h2>
    <p>If You Are Staff, Your Service is Here</p>
    <form method="post">
        <button type="submit" name="staff" class="btn-block">Staff Page</button>
    </form>
</div>

<div class="card">
    <h2>Admin Page</h2>
    <p>If You Are Admin, Your Service is Here</p>
    <form method="post">
        <button type="submit" name="admin" class="btn-block">Admin Page</button>
    </form>
</div>

<div class="card">
    <h2>🎓 Congratulations to our next graduating doctors and other hospital staff</h2>
</div>

<div class="news" id="news">
    <h1>Posts and News</h1>
    <h3>For all our Hospital Management staff: the next meeting session is closed, so all staff must be dedicated on time.</h3>
</div>

<div class="card" id="appointment">
    <h2>Appointment Request Page</h2>
    <p class="msg-ok"><?php echo htmlspecialchars($sucssess); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>

    <form method="post">
        Enter Your Card Number (optional):<br>
        <input type="number" placeholder="Card No" name="cno">
        <br>
        Enter Full Name:<br>
        <input type="text" placeholder="Full Name" name="name" required>
        <br>
        Refer Specialities (optional):<br>
        <input type="text" placeholder="Refer Specialities" name="spe">
        <br>
        Description About Your Appointment:<br>
        <input type="text" placeholder="Description" name="description" required>
        <br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
</div>

<footer>&copy; 2026 Powered By Aminu</footer>

</body>
</html>
