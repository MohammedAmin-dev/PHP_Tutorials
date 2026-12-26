<?php
include 'conn.php';

$upload_folder = __DIR__ . '/Uploads/';

$success = '';
$error = '';

// 1. Uploads folder ከሌለ መፍጠር
if (!is_dir($upload_folder)) {
    mkdir($upload_folder, 0755, true);
}

if (isset($_POST['upload'])) {

    // 2. ከ $_FILES መረጃ ማውጣት
    $name = basename($_FILES['file']['name']);
    $tmp = $_FILES['file']['tmp_name'];
    $size = $_FILES['file']['size'];
    $upload_error = $_FILES['file']['error'];

    // 3. File size በbytes ነው፤ 5 MB ወደ bytes መቀየር
    $max_size = 5 * 1024 * 1024;

    // 4. የፋይሉን extension ማውጣት
    $extension = strtolower(
        pathinfo($name, PATHINFO_EXTENSION)
    );

    // 5. ለዚህ የመማሪያ ስርዓት የምንፈቅዳቸው extensions
    $allowed = [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'pdf', 'txt',
        'doc', 'docx',
        'xls', 'xlsx',
        'ppt', 'pptx',
        'mp3', 'wav',
        'mp4', 'webm'
    ];

    // 6. Upload error መፈተሽ
    if ($upload_error !== UPLOAD_ERR_OK) {

        $error = 'File Upload Failed!';

    } elseif ($size > $max_size) {

        $error = 'Maximum File Size Is 5 MB!';

    } elseif (!in_array($extension, $allowed, true)) {

        $error = 'This File Type Is Not Allowed!';

    } else {

        // 7. የቀድሞ ፋይል እንዳይተካ ልዩ ስም መፍጠር
        $saved_name = uniqid('file_', true) . '.' . $extension;

        $destination = $upload_folder . $saved_name;

        // 8. ፋይሉን ከtemporary folder ወደ Uploads ማንቀሳቀስ
        if (move_uploaded_file($tmp, $destination)) {

            // 9. Database ውስጥ መረጃውን ማስገባት
            // size በbytes እንጂ MB አይደለም
            $sql = "INSERT INTO uploads (name, type, size)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                'ssi',
                $saved_name,
                $extension,
                $size
            );

            if ($stmt->execute()) {

                $success = 'File Uploaded Successfully!';

            } else {

                // 10. Insert ካልተሳካ ከfolder ማጥፋት
                unlink($destination);
                $error = 'Database Insert Failed!';
            }

            $stmt->close();

        } else {

            $error = 'Unable To Move File!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
</head>
<body>

<h2>Upload Your File</h2>

<?php if ($success != '') { ?>
    <p style="color:green">
        <?= htmlspecialchars($success) ?>
    </p>
<?php } ?>

<?php if ($error != '') { ?>
    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>
<?php } ?>

<form method="post" enctype="multipart/form-data">

    <input type="file" name="file" required>

    <button type="submit" name="upload">
        Upload
    </button>

</form>

<p><a href="index.php">View All Files</a></p>

</body>
</html>