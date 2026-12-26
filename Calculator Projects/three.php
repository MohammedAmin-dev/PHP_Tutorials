
<?php
//ai
// PHP CALCULATOR - PRACTICAL 3
// Integer validation + advanced conditional logic

$result = null;
$note = null;

// Preserve old form values
$n1 = '';
$n2 = '';
$op = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Read and prepare input safely
    $rawN1 = $_POST['n1'] ?? '';
    $rawN2 = $_POST['n2'] ?? '';
    $rawOp = $_POST['op'] ?? '';

    // Make sure values are strings before trimming
    $n1 = is_string($rawN1) ? trim($rawN1) : '';
    $n2 = is_string($rawN2) ? trim($rawN2) : '';
    $op = is_string($rawOp) ? $rawOp : '';

    // 2. Check required fields
    if ($n1 === '' || $n2 === '') {

        $result = 'Both numbers are required!';

    } elseif ($op === '') {

        $result = 'Operator is required!';

    } else {

        // 3. Validate integer values
        $num1 = filter_var($n1, FILTER_VALIDATE_INT);
        $num2 = filter_var($n2, FILTER_VALIDATE_INT);

        if ($num1 === false || $num2 === false) {

            $result = 'Invalid numbers! Enter integers only.';

        } else {

            // 4. Whitelist allowed operators
            $operators = ['+', '-', '*', '/', '%'];

            if (!in_array($op, $operators, true)) {

                $result = 'Invalid operator!';

            } else {

                // 5. Perform the selected operation
                if ($op === '/') {

                    if ($num2 === 0) {
                        $result = 'Cannot divide by zero!';
                    } else {
                        $result = $num1 / $num2;
                    }

                } elseif ($op === '%') {

                    if ($num2 === 0) {
                        $result = 'Cannot use modulo with zero!';
                    } else {

                        $result = $num1 % $num2;

                        // Check whether the FIRST number is even or odd
                        if ($num1 % 2 === 0) {
                            $note = 'The first number is EVEN.';
                        } else {
                            $note = 'The first number is ODD.';
                        }
                    }

                } elseif ($op === '+') {

                    $result = $num1 + $num2;

                } elseif ($op === '-') {

                    $result = $num1 - $num2;

                } elseif ($op === '*') {

                    $result = $num1 * $num2;

                } else {

                    $result = 'Invalid operation!';
                }
            }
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

    <meta name="description"
          content="A PHP calculator practical project">

    <meta property="og:title"
          content="PHP Calculator - Practical 3">

    <meta property="og:description"
          content="An integer calculator built with PHP">

    <meta property="og:type" content="website">

    <title>PHP Calculator - Practical 3</title>
</head>

<body>

    <h1>PHP Calculator - Practical 3</h1>

    <?php if ($result !== null): ?>

        <div class="result-box">
            <h2>
                <?= htmlspecialchars(
                    (string)$result,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                ); ?>
            </h2>

            <?php if ($note !== null): ?>
                <p>
                    <?= htmlspecialchars(
                        $note,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ); ?>
                </p>
            <?php endif; ?>
        </div>

    <?php endif; ?>

    <form method="post" action="">

        <label for="n1">Number 1:</label>

        <input
            type="number"
            name="n1"
            id="n1"
            placeholder="Enter first number"
            step="1"
            value="<?= htmlspecialchars($n1, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <label for="op">Operator:</label>

        <select name="op" id="op" required>

            <option value=""
                disabled
                <?= $op === '' ? 'selected' : ''; ?>>
                Choose Operator
            </option>

            <option value="+"
                <?= $op === '+' ? 'selected' : ''; ?>>
                Addition
            </option>

            <option value="-"
                <?= $op === '-' ? 'selected' : ''; ?>>
                Subtraction
            </option>

            <option value="*"
                <?= $op === '*' ? 'selected' : ''; ?>>
                Multiplication
            </option>

            <option value="/"
                <?= $op === '/' ? 'selected' : ''; ?>>
                Division
            </option>

            <option value="%"
                <?= $op === '%' ? 'selected' : ''; ?>>
                Modulo
            </option>

        </select>

        <br><br>

        <label for="n2">Number 2:</label>

        <input
            type="number"
            name="n2"
            id="n2"
            placeholder="Enter second number"
            step="1"
            value="<?= htmlspecialchars($n2, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <button type="submit" name="calculate" value="1">
            Calculate
        </button>

    </form>

</body>
</html>
