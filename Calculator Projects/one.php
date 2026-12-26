<?php
//ai
$result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $num1 = $_POST['num1'] ?? '';
    $op   = $_POST['op'] ?? '';
    $num2 = $_POST['num2'] ?? '';

    // Check required fields
    if ($num1 !== '' && $num2 !== '' && $op !== '') {

        // Check numeric values
        if (filter_var($num1, FILTER_VALIDATE_INT) !== false &&
            filter_var($num2, FILTER_VALIDATE_INT) !== false) {

            $no1 = (int)$num1;
            $no2 = (int)$num2;

            // Check allowed operators
            if (in_array($op, ['+', '-', '*', '/'], true)) {

                if ($op === '+') {
                    $result = $no1 + $no2;

                } elseif ($op === '-') {
                    $result = $no1 - $no2;

                } elseif ($op === '*') {
                    $result = $no1 * $no2;

                } elseif ($op === '/') {

                    if ($no2 === 0) {
                        $result = 'Cannot divide by zero!';
                    } else {
                        $result = $no1 / $no2;
                    }
                }

            } else {
                $result = 'Invalid operator!';
            }

        } else {
            $result = 'Inputs must be integers!';
        }

    } else {
        $result = 'All fields are required!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>PHP Calculator</title>

    <meta name="description"
          content="My first PHP calculator project">

    <meta property="og:title"
          content="PHP Calculator">

    <meta property="og:description"
          content="My first PHP practical project">

</head>
<body>

    <h1>Simple Calculator With PHP</h1>

    <?php if ($result !== '') { ?>
        <div id="result-box">
            <h2><?= htmlspecialchars((string)$result); ?></h2>
        </div>
    <?php } ?>

    <div id="calculator-box">

        <form method="POST" action="">

            Number One:
            <input
                type="number"
                name="num1"
                placeholder="Enter Number One"
                step="1"
                required
            >

            <br><br>

            Operator:

            <select name="op" required>
                <option value="" selected disabled>
                    Choose operator
                </option>

                <option value="+">Addition (+)</option>
                <option value="-">Subtraction (-)</option>
                <option value="*">Multiplication (*)</option>
                <option value="/">Division (/)</option>
            </select>

            <br><br>

            Number Two:
            <input
                type="number"
                name="num2"
                placeholder="Enter Number Two"
                step="1"
                required
            >

            <br><br>

            <input
                type="submit"
                value="Calculate"
            >

        </form>

    </div>

</body>
</html>