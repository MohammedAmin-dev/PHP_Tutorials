<?php

if (isset($_POST['login']))
{
    $username = trim($_POST['un']);
    $password = $_POST['pass'];

    if (!empty($username) && !empty($password))
    {
        if (ctype_alpha($username))
        {
            setcookie(
                'username',
                $username,
                time() + (60 * 60 * 24)
            );

            echo 'Cookie is Saved Successfully!<br>';
        }
        else
        {
            echo 'Invalid Username';
        }
    }
    else
    {
        echo 'Please Fill All Fields';
    }
}


// Read cookie from a request where browser sent it
if (isset($_COOKIE['username']))
{
    echo 'Your Cookie Is :- ' .
         htmlspecialchars($_COOKIE['username']);
}
else
{
    echo 'Cookie is not available<br>
	Or Refresh To See It';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Session & Cookie Management</title>
</head>

<body>

<form action="" method="post">

    <h1>Cookies</h1>

    <input
        type="text"
        name="un"
        placeholder="Username"
        required
    >

    <br>

    <input
        type="password"
        name="pass"
        placeholder="Password"
        required
    >

    <br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

</body>
</html>