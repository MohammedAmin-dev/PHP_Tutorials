
<?php
//ai
// Initial result: null means no result yet
$result = null;

// Check request method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check whether Calculate button was submitted
    if (isset($_POST['calculate'])) {

        // Get submitted values safely
        $n1 = $_POST['num1'] ?? '';
        $n2 = $_POST['num2'] ?? '';
        $op = $_POST['op'] ?? '';

        // Validate required fields
        if ($n1 !== '' && $n2 !== '' && $op !== '') {

            // Validate integer inputs
            $valid1 = filter_var($n1, FILTER_VALIDATE_INT);
            $valid2 = filter_var($n2, FILTER_VALIDATE_INT);

            if ($valid1 !== false && $valid2 !== false) {

                // Convert to integers
                $no1 = (int)$n1;
                $no2 = (int)$n2;

                // Allowed operators
                $allowed = ['+', '-', '*', '/', '%'];

                // Check operator
                if (in_array($op, $allowed, true)) {

                    // Calculation using switch
                    switch ($op) {

                        case '+':

                            $result = $no1 + $no2;
                            break;

                        case '-':

                            $result = $no1 - $no2;
                            break;

                        case '*':

                            $result = $no1 * $no2;
                            break;

                        case '/':

                            if ($no2 === 0) {
                                $result = 'Cannot divide by zero!';
                            } else {
                                $result = $no1 / $no2;
                            }

                            break;

                        case '%':

                            if ($no2 === 0) {
                                $result = 'Cannot use modulo with zero!';
                            } else {
                                $result = $no1 % $no2;
                            }

                            break;

                        default:

                            $result = 'Invalid operator!';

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
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PHP Calculator</title>

    <meta name="description"
          content="My second PHP calculator practical project">

    <meta property="og:title"
          content="PHP Calculator">

    <meta property="og:description"
          content="My second PHP calculator practical project">

    <meta property="og:type"
          content="website">

</head>

<body>

    <h1>Second PHP Calculator</h1>

    <?php if ($result !== null): ?>

        <div class="result-box">

            <h2>
                <?= htmlspecialchars(
                    (string)$result,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                ) ?>
            </h2>

        </div>

    <?php endif; ?>

    <div class="calculator-box">

        <form method="POST" action="">

            Number 1:

            <input
                type="number"
                name="num1"
                step="1"
                required
            >

            <br><br>

            Operator:

            <select name="op" required>

                <option value="" selected disabled>
                    Choose Operator
                </option>

                <option value="+">Addition (+)</option>
                <option value="-">Subtraction (-)</option>
                <option value="*">Multiplication (*)</option>
                <option value="/">Division (/)</option>
                <option value="%">Modulo (%)</option>

            </select>

            <br><br>

            Number 2:

            <input
                type="number"
                name="num2"
                step="1"
                required
            >

            <br><br>

            <button
                type="submit"
                name="calculate"
                value="1"
            >
                Calculate
            </button>

        </form>

    </div>

</body>
</html>
