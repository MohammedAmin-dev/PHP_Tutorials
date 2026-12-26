<?php

if (isset($_POST['save_language']))
{
    $language = $_POST['language'];

    if ($language === 'amharic' ||
        $language === 'english')
    {
        setcookie(
            'language',
            $language,
            time() + (60 * 60 * 24 * 30)
        );

        echo 'Language Preference Saved!<br>';
    }
}


if (isset($_COOKIE['language']))
{
    $language = $_COOKIE['language'];

    if ($language === 'amharic')
    {
        echo 'እንኳን ወደ Code With Aminu በደህና መጡ!';
    }
    elseif ($language === 'english')
    {
        echo 'Welcome to Code With Aminu!';
    }
}
else
{
    echo 'Please Choose Your Language';
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Language Preference</title>
</head>

<body>

<h1>Select Language</h1>

<form method="post">

    <select name="language">

        <option value="amharic">
            Amharic
        </option>

        <option value="english">
            English
        </option>

    </select>

    <button
        type="submit"
        name="save_language"
    >
        Save Language
    </button>

</form>

</body>
</html>