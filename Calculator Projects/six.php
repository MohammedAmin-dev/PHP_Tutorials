
<?php

// Default Values
$result = null;
$n1 = '';
$n2 = '';
$op = '';
$error = '';


// Validate Function
function validate(string $no1, string $no2, string $op): bool|string
{
    // Check Empty Fields
    if (trim($no1) === '' || trim($no2) === '' || $op === '') {
        return 'All Fields Are Required!';
    }

    // Validate Integers
    $number1 = filter_var($no1, FILTER_VALIDATE_INT);
    $number2 = filter_var($no2, FILTER_VALIDATE_INT);

    if ($number1 === false || $number2 === false) {
        return 'Invalid Numbers! Please Enter Integers.';
    }

    // Allowed Operators
    $allowed_operators = ['+', '-', '*', '/'];

    if (!in_array($op, $allowed_operators, true)) {
        return 'Invalid Operator!';
    }

    // Check Division By Zero
    if ($op === '/' && $number2 === 0) {
        return 'You Cannot Divide By Zero!';
    }

    return true;
}


// Calculate Function
function calculate(int $no1, int $no2, string $op): int|float
{
    return match ($op) {
        '+' => $no1 + $no2,
        '-' => $no1 - $no2,
        '*' => $no1 * $no2,
        '/' => $no1 / $no2
    };
}


// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receive POST Values
    $n1 = $_POST['no1'] ?? '';
    $n2 = $_POST['no2'] ?? '';
    $op = $_POST['op'] ?? '';

    // Ensure Input Values Are Strings
    if (!is_string($n1) || !is_string($n2) || !is_string($op)) {
        $error = 'Invalid Input Data!';
    } else {

        // Validate Input
        $check = validate($n1, $n2, $op);

        if ($check === true) {

            // Convert Validated Values To Integers
            $number1 = (int) $n1;
            $number2 = (int) $n2;

            // Perform Calculation
            $result = calculate($number1, $number2, $op);

        } else {

            $error = $check;

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>PHP Calculator Part 6</title>

</head>

<body>

    <h1>PHP Calculator Part 6</h1>

    <!-- Display Error -->

    <?php if ($error !== ''): ?>

        <h3 style="color:red">
            <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </h3>

    <?php endif; ?>


    <!-- Display Result -->

    <?php if ($result !== null): ?>

        <h2>
            Result:
            <?= htmlspecialchars(
                (string) $result,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>
        </h2>

    <?php endif; ?>


    <!-- Calculator Form -->

    <form action="" method="POST" id="frm">

        Number 1:

        <input
            type="number"
            name="no1"
            id="no1"
            step="1"
            value="<?= htmlspecialchars($n1, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Enter Number One"
            required
        >

        <br><br>


        Operator:

        <select name="op" id="op" required>

            <option
                value=""
                disabled
                <?= $op === '' ? 'selected' : ''; ?>
            >
                Select Operator
            </option>

            <option value="+"
                <?= $op === '+' ? 'selected' : ''; ?>>
                Addition (+)
            </option>

            <option value="-"
                <?= $op === '-' ? 'selected' : ''; ?>>
                Subtraction (-)
            </option>

            <option value="*"
                <?= $op === '*' ? 'selected' : ''; ?>>
                Multiplication (*)
            </option>

            <option value="/"
                <?= $op === '/' ? 'selected' : ''; ?>>
                Division (/)
            </option>

        </select>

        <br><br>


        Number 2:

        <input
            type="number"
            name="no2"
            id="no2"
            step="1"
            value="<?= htmlspecialchars($n2, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Enter Number Two"
            required
        >

        <br><br>


        <button type="submit" name="calculate" id="calculate">
            Calculate
        </button>

    </form>


    <!-- JavaScript Validation -->

    <script>

        const frm = document.getElementById('frm');

        const n1 = document.getElementById('no1');

        const n2 = document.getElementById('no2');

        const op = document.getElementById('op');


        frm.addEventListener('submit', (e) => {

            // 1. Check Empty Fields

            if (n1.value.trim() === '' || n2.value.trim() === '') {

                e.preventDefault();

                alert('Both Numbers Are Required');

                return;
            }


            // 2. Check Operator

            if (op.value === '') {

                e.preventDefault();

                alert('Please Select An Operator');

                return;
            }


            // 3. Convert Values To Numbers

            const number1 = Number(n1.value);

            const number2 = Number(n2.value);


            // 4. Check Integer Values

            if (
                !Number.isInteger(number1) ||
                !Number.isInteger(number2)
            ) {

                e.preventDefault();

                alert('Please Enter Valid Integers');

                return;
            }


            // 5. Check Division By Zero

            if (op.value === '/' && number2 === 0) {

                e.preventDefault();

                alert('You Cannot Divide By Zero');

                return;
            }


            // 6. Validation Passed

            console.log('Client Validation Passed');

            console.log(
                `Operation: ${number1} ${op.value} ${number2}`
            );

        });

    </script>

</body>

</html>
