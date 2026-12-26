
<?php

// =====================================
// 1. FUNCTION DECLARATION
// =====================================

function calculate(int $num1, string $op, int $num2): string
{
    switch ($op) {

        case '+':
            return (string)($num1 + $num2);

        case '-':
            return (string)($num1 - $num2);

        case '*':
            return (string)($num1 * $num2);

        case '/':

            if ($num2 === 0) {
                return "You Cannot Divide By Zero!";
            }

            return (string)($num1 / $num2);

        case '%':

            if ($num2 === 0) {
                return "You Cannot Use Modulo By Zero!";
            }

            return (string)($num1 % $num2);

        default:
            return "Invalid Operator!";
    }
}


// =====================================
// 2. INITIALIZATION
// =====================================

$result = null;

$n1 = '';
$n2 = '';
$op = '';


// =====================================
// 3. REQUEST METHOD CHECK
// =====================================

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    // =================================
    // 4. RETRIEVE RAW POST DATA
    // =================================

    $rawN1 = $_POST['num1'] ?? '';
    $rawN2 = $_POST['num2'] ?? '';
    $rawOp = $_POST['op'] ?? '';

    // =================================
    // 5. CHECK DATA TYPES AND TRIM
    // =================================

    $n1 = is_string($rawN1) ? trim($rawN1) : '';
    $n2 = is_string($rawN2) ? trim($rawN2) : '';
    $op = is_string($rawOp) ? $rawOp : '';

    // =================================
    // 6. REQUIRED VALIDATION
    // =================================

    if ($n1 === '' || $n2 === '') {

        $result = "Both Numbers Are Required!";

    } elseif ($op === '') {

        $result = "Operator Is Required!";

    } else {

        // =============================
        // 7. INTEGER VALIDATION
        // =============================

        $validNum1 = filter_var($n1, FILTER_VALIDATE_INT);
        $validNum2 = filter_var($n2, FILTER_VALIDATE_INT);

        if ($validNum1 === false || $validNum2 === false) {

            $result = "Please Enter Valid Integers!";

        } else {

            // =========================
            // 8. OPERATOR VALIDATION
            // =========================

            $allowed = ['+', '-', '*', '/', '%'];

            if (!in_array($op, $allowed, true)) {

                $result = "Invalid Operator!";

            } else {

                // =====================
                // 9. FUNCTION CALL
                // =====================

                $result = calculate(
                    $validNum1,
                    $op,
                    $validNum2
                );
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Calculator Part 4</title>
</head>

<body>

    <h1>PHP Calculator Part 4</h1>

    <!-- =================================
         10. RESULT DISPLAY
    ================================== -->

    <?php if ($result !== null): ?>

        <h2>
            <?= htmlspecialchars(
                $result,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?>
        </h2>

    <?php endif; ?>


    <!-- =================================
         11. HTML FORM
    ================================== -->

    <form action="" method="POST" id="myForm">

        <label for="num1">Number 1:</label>

        <input
            type="number"
            name="num1"
            id="num1"
            placeholder="Enter Number One"
            step="1"
            value="<?= htmlspecialchars($n1, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>


        <label for="op">Operator:</label>

        <select name="op" id="op" required>

            <option
                value=""
                disabled
                <?= $op === '' ? 'selected' : ''; ?>
            >
                Choose Operator
            </option>

            <option value="+" <?= $op === '+' ? 'selected' : ''; ?>>
                Addition (+)
            </option>

            <option value="-" <?= $op === '-' ? 'selected' : ''; ?>>
                Subtraction (-)
            </option>

            <option value="*" <?= $op === '*' ? 'selected' : ''; ?>>
                Multiplication (*)
            </option>

            <option value="/" <?= $op === '/' ? 'selected' : ''; ?>>
                Division (/)
            </option>

            <option value="%" <?= $op === '%' ? 'selected' : ''; ?>>
                Modulo (%)
            </option>

        </select>

        <br><br>


        <label for="num2">Number 2:</label>

        <input
            type="number"
            name="num2"
            id="num2"
            placeholder="Enter Number Two"
            step="1"
            value="<?= htmlspecialchars($n2, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>


        <button type="submit" name="calculate" id="calculate">
            Calculate
        </button>

    </form>


    <!-- =================================
         12. JAVASCRIPT VALIDATION
    ================================== -->

    <script>

        const form = document.getElementById('myForm');

        const n1 = document.getElementById('num1');
        const n2 = document.getElementById('num2');
        const op = document.getElementById('op');


        form.addEventListener('submit', function(event) {

            if (n1.value.trim() === '' || n2.value.trim() === '') {

                event.preventDefault();

                alert('Both Numbers Are Required!');

                return;
            }


            if (op.value === '') {

                event.preventDefault();

                alert('Please Choose An Operator!');

                return;
            }


            if (
                !Number.isInteger(Number(n1.value)) ||
                !Number.isInteger(Number(n2.value))
            ) {

                event.preventDefault();

                alert('Please Enter Valid Integers!');

                return;
            }


            console.log('Client Validation Passed');

        });

    </script>

</body>
</html>
