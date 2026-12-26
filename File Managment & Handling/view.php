<?php
include 'conn.php';

// 1. ID ከURL ማግኘት
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('Invalid File ID!');
}

// 2. በID መሠረት አንድ row መፈለግ
$sql = "SELECT * FROM uploads WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();
$file = $result->fetch_assoc();

if (!$file) {
    die('File Record Not Found!');
}

$file_url = 'Uploads/' . rawurlencode($file['name']);
$ext = strtolower($file['type']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View File</title>
</head>
<body>

<h1>File Details</h1>

<p>ID: <?= (int)$file['id'] ?></p>
<p>Name: <?= htmlspecialchars($file['name']) ?></p>
<p>Type: <?= htmlspecialchars($file['type']) ?></p>
<p>Size: <?= round($file['size'] / 1024 / 1024, 2) ?> MB</p>
<p>Date: <?= htmlspecialchars($file['uploaded_at']) ?></p>

<hr>

<?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) { ?>

    <img src="<?= htmlspecialchars($file_url) ?>"
         alt="Uploaded image" width="350">

<?php } elseif ($ext === 'pdf') { ?>

    <iframe src="<?= htmlspecialchars($file_url) ?>"
            width="100%" height="500">
    </iframe>

<?php } elseif (in_array($ext, ['mp3', 'wav'], true)) { ?>

    <audio controls>
        <source src="<?= htmlspecialchars($file_url) ?>">
    </audio>

<?php } elseif (in_array($ext, ['mp4', 'webm'], true)) { ?>

    <video controls width="400">
        <source src="<?= htmlspecialchars($file_url) ?>">
    </video>

<?php } else { ?>

    <p>
        <a href="<?= htmlspecialchars($file_url) ?>" target="_blank">
            Open or Download File
        </a>
    </p>

<?php } ?>

<p><a href="index.php">Back to Files</a></p>

</body>
</html>