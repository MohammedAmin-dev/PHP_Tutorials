<?php

include('conn.php');



$error     = "";

$duplicate = "";

$invalid   = "";

$sucssess  = "";



if (isset($_POST['reg'])) {



    $cno  = trim($_POST['cno']);

    $name = trim($_POST['name']);

    $eml  = trim($_POST['eml']);

    $pno  = trim($_POST['pno']);



    // Basic validation #1: required fields must not be empty

    // (email stays optional)

    if (!empty($cno) && !empty($name) && !empty($pno)) {



        // Basic validation #2: Card No must be digits only

        if (ctype_digit($cno)) {



            // Basic validation #3: Phone No must be digits only

            if (ctype_digit($pno)) {



                // Basic validation #4: Card No minimum length

                if (strlen($cno) >= 4) {



                    // Basic validation #5: if an email was typed, it

                    // must be a real email format. Empty is allowed.

                    if ($eml === '' || filter_var($eml, FILTER_VALIDATE_EMAIL)) {



                        // Duplicate checks: Card No AND Phone No AND

                        // (if given) Email must all be unique

                        $dup_sql = "SELECT P_Id FROM Patients

                                    WHERE P_CardNo=? OR P_PhoneNo=?" .

                                    ($eml !== '' ? " OR P_Email=?" : "");

                        $dup_stmt = $conn->prepare($dup_sql);

                        if ($eml !== '') {

                            $dup_stmt->bind_param('iss', $cno, $pno, $eml);

                        } else {

                            $dup_stmt->bind_param('is', $cno, $pno);

                        }

                        $dup_stmt->execute();

                        $dup_result = $dup_stmt->get_result();



                        if ($dup_result->num_rows == 0) {



                            $sql = "INSERT INTO Patients (P_CardNo, P_Name, P_Email, P_PhoneNo)

                                    VALUES (?,?,?,?)";

                            $stmt = $conn->prepare($sql);

                            $stmt->bind_param('issi', $cno, $name, $eml, $pno);

                            $stmt->execute();

                            $stmt->close();



                            $sucssess = 'Patient Registered Sucssesfully 🔔';



                        } else {

                            $duplicate = "This Card No, Phone No, or Email is Already Registered!";

                        }



                    } else {

                        $invalid = "Please Enter a Valid Email Address";

                    }



                } else {

                    $invalid = "Card No Must Be at Least 4 Digits";

                }



            } else {

                $invalid = "Phone No is Invalid";

            }



        } else {

            $invalid = "Card No is Invalid";

        }



    } else {

        $error = 'All Fields Are Required!';

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>



<nav class="nav">

    <a href="index.php">Home</a>

</nav>



<h1 class="page-title">Welcome to Dessei General Hospital</h1>



<div class="card">

    <h2>New Patient Registration</h2>



    <p class="msg-error"><?php echo htmlspecialchars($error); ?></p>

    <p class="msg-error"><?php echo htmlspecialchars($duplicate); ?></p>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>

    <p class="msg-ok"><?php echo htmlspecialchars($sucssess); ?></p>



    <form method="post">

        Card Number:-

        <input type="number" name="cno" placeholder="Card No" min="1000" max="999999" required>

        <br>

        Full Name:-

        <input type="text" name="name" placeholder="Full Name" minlength="3" required>

        <br>

        E-mail Address (optional):-

        <input type="email" name="eml" placeholder="Email Address">

        <br>

        Phone Number:-

        <input type="tel" name="pno" placeholder="Phone No" minlength="10" required>

        <br><br>

        <button type="submit" name="reg">Register</button>

    </form>

</div>



</body>

</html>

