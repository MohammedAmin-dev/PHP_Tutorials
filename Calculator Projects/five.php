
<?php

// ==================================
// 1. INITIALIZATION
// ==================================

$result = null;

$n1 = '';
$n2 = '';
$op = '';


// ==================================
// 2. VALIDATION FUNCTION
// ==================================

function validate($n1, $n2): string|bool
{
    if (!is_string($n1) || !is_string($n2)) {
        return 'Invalid Input Type';
    }

    $n1 = trim($n1);
    $n2 = trim($n2);

    if ($n1 === '' || $n2 === '') {
        return 'Both Numbers Are Required';
    }

    $number1 = filter_var($n1, FILTER_VALIDATE_INT);
    $number2 = filter_var($n2, FILTER_VALIDATE_INT);

    if ($number1 === false || $number2 === false) {
        return 'Please Enter Valid Integers';
    }

    return true;
}


// ==================================
// 3. CALCULATION FUNCTION
// ==================================

function calc(int $n1, string $op, int $n2): string
{
    switch ($op) {

        case '+':

            return (string)($n1 + $n2);

        case '-':

            return (string)($n1 - $n2);

        case '*':

            return (string)($n1 * $n2);

        case '/':

            if ($n2 === 0) {
                return 'Error: Cannot Divide By Zero!';
            }

            return (string)($n1 / $n2);

        default:

            return 'Invalid Operator';
    }
}


// ==================================
// 4. FORM HANDLING
// ==================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Receive form data

    $n1 = $_POST['no1'] ?? '';
    $n2 = $_POST['no2'] ?? '';
    $op = $_POST['op'] ?? '';

    // Validate numbers

    $check = validate($n1, $n2);

    if ($check === true) {

        // Validate operator

        $allowed = ['+', '-', '*', '/'];

        if (!is_string($op) || !in_array($op, $allowed, true)) {

            $result = 'Invalid Operator';

        } else {

            // Convert validated values to integers

            $number1 = (int)trim($n1);
            $number2 = (int)trim($n2);

            // Call calculation function

            $result = calc($number1, $op, $number2);
        }

    } else {

        // Receive validation error

        $result = $check;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Calculator Part 5</title>

</head>

<body>

    <h1>PHP Calculator Part 5</h1>

    <!-- Display Result -->

    <?php if ($result !== null): ?>

        <h2>
            Result:
            <?= htmlspecialchars(
                $result,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>
        </h2>

    <?php endif; ?>


    <!-- Form -->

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

        const btn = document.getElementById('calculate');

        const n1 = document.getElementById('no1');

        const n2 = document.getElementById('no2');

        const op = document.getElementById('op');


        frm.addEventListener('submit', (e) => {

            if (n1.value.trim() === '' || n2.value.trim() === '') {

                e.preventDefault();

                alert('Both Numbers Are Required');

                return;
            }


            if (op.value === '') {

                e.preventDefault();

                alert('Operator Is Required');

                return;
            }


            if (
                !Number.isInteger(Number(n1.value)) ||
                !Number.isInteger(Number(n2.value))
            ) {

                e.preventDefault();

                alert('Please Enter Valid Integers');

                return;
            }


            console.log('Client Validation Passed');

            console.log(
                `Operation: ${n1.value} ${op.value} ${n2.value}`
            );

        });

    </script>

</body>

</html>
