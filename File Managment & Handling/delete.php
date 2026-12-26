<?php
include 'conn.php';

$folder = __DIR__ . '/Uploads/';

// 1. ID ከGET ማግኘት
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('Invalid File ID!');
}

// 2. የተመረጠውን file መፈለግ
$stmt = $conn->prepare("SELECT * FROM uploads WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

$file = $stmt->get_result()->fetch_assoc();

if (!$file) {
    die('File Record Not Found!');
}

$message = '';

// 3. የማጥፋት ማረጋገጫ form ሲላክ
if (isset($_POST['confirm_delete'])) {

    $path = $folder . $file['name'];

    // 4. ፋይሉ ካለ ከfolder ማጥፋት
    if (is_file($path)) {

        if (!unlink($path)) {
            die('Unable To Delete Physical File!');
        }
    }

    // 5. ከfolder ከተጠፋ በኋላ database row ማጥፋት
    $stmt = $conn->prepare("DELETE FROM uploads WHERE id = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {

        header('Location: index.php');
        exit;

    } else {

        $message = 'Database Delete Failed!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete File</title>
</head>
<body>

<h2>Delete File?</h2>

<p>
    ይህን ፋይል ማጥፋት ትፈልጋለህ?
</p>

<p>Name: <?= htmlspecialchars($file['name']) ?></p>

<?php if ($message != '') { ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php } ?>

<form method="post">

    <!-- GET ID ፋይሉን ይለያል፤ POST ማጥፋቱን ያረጋግጣል -->
    <button type="submit" name="confirm_delete">
        Yes, Delete File
    </button>

    <a href="index.php">Cancel</a>

</form>

</body>
</html>