<?php
include 'conn.php';

$folder = __DIR__ . '/Uploads/';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('Invalid ID!');
}

// 1. የተመረጠውን row ማግኘት
$stmt = $conn->prepare("SELECT * FROM uploads WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

$file = $stmt->get_result()->fetch_assoc();

if (!$file) {
    die('File Not Found!');
}

$message = '';

// 2. Rename form ሲላክ
if (isset($_POST['update'])) {

    // የአዲሱን ስም ከform ማግኘት
    $new_base = trim($_POST['new_name']);

    // ስሙ የተፈቀዱ ቁምፊዎችን ብቻ እንዲይዝ
    $new_base = preg_replace('/[^A-Za-z0-9_-]/', '_', $new_base);

    // የቀድሞውን extension መጠበቅ
    $extension = strtolower($file['type']);
    $new_name = $new_base . '.' . $extension;

    $old_path = $folder . $file['name'];
    $new_path = $folder . $new_name;

    if ($new_base == '') {

        $message = 'Please Enter A File Name!';

    } elseif ($new_name == $file['name']) {

        $message = 'This Is Already The Current Name!';

    } elseif (file_exists($new_path)) {

        $message = 'This File Name Already Exists!';

    } elseif (!is_file($old_path)) {

        $message = 'Physical File Not Found!';

    } else {

        // 3. በfolder ውስጥ ያለውን file መቀየር
        if (rename($old_path, $new_path)) {

            // 4. Database ውስጥም ስሙን ማዘመን
            $sql = "UPDATE uploads SET name = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('si', $new_name, $id);

            if ($stmt->execute()) {

                header('Location: index.php');
                exit;

            } else {

                // Database update ካልተሳካ የቀድሞውን ስም ለመመለስ መሞከር
                rename($new_path, $old_path);
                $message = 'Database Update Failed!';
            }
        } else {

            $message = 'Unable To Rename File!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rename File</title>
</head>
<body>

<h2>Rename File</h2>

<p>Current Name: <?= htmlspecialchars($file['name']) ?></p>

<?php if ($message != '') { ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php } ?>

<form method="post">

    <!-- የextension ን ከinput ውጭ እናሳያለን -->
    <input type="text"
           name="new_name"
           placeholder="Enter new name without extension"
           required>

    <strong>.<?= htmlspecialchars($file['type']) ?></strong>

    <button type="submit" name="update">Update Name</button>

</form>

<p><a href="index.php">Back</a></p>

</body>
</html>