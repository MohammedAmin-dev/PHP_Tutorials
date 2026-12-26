
<?php

// ==================================
// 1. DEFAULT VALUES
// ==================================

$result = null;
$error = '';

$n1 = '';
$n2 = '';
$op = '';


// ==================================
// 2. VALIDATION FUNCTION
// ==================================

function validate(string $n1, string $n2, string $op): bool|string
{
    // Check empty inputs

    if (trim($n1) === '') {
        return 'Number 1 is required!';
    }

    if (trim($n2) === '') {
        return 'Number 2 is required!';
    }

    if ($op === '') {
        return 'Operator is required!';
    }


    // Validate integer numbers

    $number1 = filter_var($n1, FILTER_VALIDATE_INT);
    $number2 = filter_var($n2, FILTER_VALIDATE_INT);


    if ($number1 === false) {
        return 'Number 1 must be a valid integer!';
    }

    if ($number2 === false) {
        return 'Number 2 must be a valid integer!';
    }


    // Check allowed operators

    $allowed_operators = ['+', '-', '*', '/', '%'];

    if (!in_array($op, $allowed_operators, true)) {
        return 'Invalid Operator!';
    }


    // All validations passed

    return true;
}


// ==================================
// 3. CALCULATION FUNCTION
// ==================================

function calculate(int $n1, int $n2, string $op): int|float
{

    // Division by zero

    if ($op === '/' && $n2 === 0) {

        throw new DomainException(
            'You Cannot Divide By Zero!'
        );

    }


    // Modulo by zero

    if ($op === '%' && $n2 === 0) {

        throw new DomainException(
            'You Cannot Use Modulo By Zero!'
        );

    }


    // Perform calculation

    return match ($op) {

        '+' => $n1 + $n2,

        '-' => $n1 - $n2,

        '*' => $n1 * $n2,

        '/' => $n1 / $n2,

        '%' => $n1 % $n2,

        default => throw new InvalidArgumentException(
            'Invalid Operator!'
        )

    };

}


// ==================================
// 4. HANDLE POST REQUEST
// ==================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // Get submitted values

    $input1 = $_POST['n1'] ?? '';
    $input2 = $_POST['n2'] ?? '';
    $inputOp = $_POST['op'] ?? '';


    // Check that submitted values are strings

    if (
        !is_string($input1) ||
        !is_string($input2) ||
        !is_string($inputOp)
    ) {

        $error = 'Invalid Form Data!';

    } else {


        // Preserve values for the form

        $n1 = $input1;
        $n2 = $input2;
        $op = $inputOp;


        // Validate inputs

        $validation = validate($n1, $n2, $op);


        if ($validation === true) {


            // Convert validated values to integers

            $number1 = (int) $n1;
            $number2 = (int) $n2;


            // Try calculation

            try {

                $result = calculate(
                    $number1,
                    $number2,
                    $op
                );

            } catch (DomainException $exception) {

                $error = $exception->getMessage();

            } catch (InvalidArgumentException $exception) {

                $error = $exception->getMessage();

            }


        } else {

            // Validation failed

            $error = $validation;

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

    <title>Advanced PHP Calculator Part 7</title>

</head>

<body>

    <h1>Advanced PHP Calculator Part 7</h1>


    <!-- Display Error -->

    <?php if ($error !== ''): ?>

        <h2 style="color:red">

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>

        </h2>

    <?php endif; ?>


    <!-- Display Result -->

    <?php if ($result !== null): ?>

        <h2 style="color:green">

            Result:

            <?= htmlspecialchars(
                (string) $result,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>

        </h2>

    <?php endif; ?>


    <!-- Calculator Form -->

    <form method="POST" id="frm">


        Number 1:

        <input
            type="number"
            name="n1"
            id="n1"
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
                Choose Operator
            </option>

            <option
                value="+"
                <?= $op === '+' ? 'selected' : ''; ?>
            >
                Addition (+)
            </option>

            <option
                value="-"
                <?= $op === '-' ? 'selected' : ''; ?>
            >
                Subtraction (-)
            </option>

            <option
                value="*"
                <?= $op === '*' ? 'selected' : ''; ?>
            >
                Multiplication (*)
            </option>

            <option
                value="/"
                <?= $op === '/' ? 'selected' : ''; ?>
            >
                Division (/)
            </option>

            <option
                value="%"
                <?= $op === '%' ? 'selected' : ''; ?>
            >
                Modulo (%)
            </option>

        </select>

        <br><br>


        Number 2:

        <input
            type="number"
            name="n2"
            id="n2"
            step="1"
            value="<?= htmlspecialchars($n2, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Enter Number Two"
            required
        >

        <br><br>


        <button type="submit" id="calculate">

            Calculate

        </button>


    </form>


    <!-- ==================================
         JAVASCRIPT VALIDATION
    =================================== -->

    <script>

        const frm = document.getElementById('frm');

        const n1 = document.getElementById('n1');

        const n2 = document.getElementById('n2');

        const op = document.getElementById('op');


        frm.addEventListener('submit', (e) => {


            // Check empty inputs

            if (
                n1.value.trim() === '' ||
                n2.value.trim() === ''
            ) {

                e.preventDefault();

                alert('Both Numbers Are Required!');

                return;

            }


            // Check operator

            if (op.value === '') {

                e.preventDefault();

                alert('Please Select An Operator!');

                return;

            }


            // Convert input values to numbers

            const number1 = Number(n1.value);

            const number2 = Number(n2.value);


            // Check integers

            if (
                !Number.isInteger(number1) ||
                !Number.isInteger(number2)
            ) {

                e.preventDefault();

                alert('Please Enter Valid Integers!');

                return;

            }


            // Check division by zero

            if (
                (op.value === '/' || op.value === '%') &&
                number2 === 0
            ) {

                e.preventDefault();

                alert('Cannot Divide Or Modulo By Zero!');

                return;

            }


            // Validation passed

            console.log('Validation Passed');

            console.log(
                `Operation: ${number1} ${op.value} ${number2}`
            );

        });

    </script>

</body>

</html>
