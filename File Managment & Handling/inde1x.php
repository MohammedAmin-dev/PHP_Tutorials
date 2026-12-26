<?php
include 'conn.php';

// 1. Search ከURL ማግኘት
$search = $_GET['search'] ?? '';

// 2. Search ካለ በname እና type መፈለግ
if ($search != '') {

    $sql = "SELECT * FROM uploads
            WHERE name LIKE ? OR type LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $keyword = "%$search%";
    $stmt->bind_param('ss', $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    // 3. Search ከሌለ ሁሉንም ፋይሎች ማሳየት
    $sql = "SELECT * FROM uploads ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>File Management System</title>

    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        .file {
            border: 1px solid #aaa;
            padding: 15px;
            margin: 15px 0;
            border-radius: 10px;
        }

        img, video, iframe {
            max-width: 100%;
        }

        a, button {
            margin: 5px;
        }
    </style>
</head>
<body>

<h1>My File Management System</h1>

<p><a href="upload.php">Upload New File</a></p>

<!-- 4. Search form -->
<form method="get">
    <input
        type="text"
        name="search"
        placeholder="Search file name or type"
        value="<?= htmlspecialchars($search) ?>"
    >
    <button type="submit">Search</button>
    <a href="index.php">Show All</a>
</form>

<hr>

<?php if ($result->num_rows > 0) { ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <?php
        // 5. Database ውስጥ ያለውን filename መጠቀም
        $file_url = 'Uploads/' . rawurlencode($row['name']);
        $ext = strtolower($row['type']);
        ?>

        <div class="file">

            <h3>
                <?= htmlspecialchars($row['name']) ?>
            </h3>

            ID:
            <?= (int)$row['id'] ?>
            <br>

            Type:
            <?= htmlspecialchars($row['type']) ?>
            <br>

            Size:
            <?= round($row['size'] / 1024 / 1024, 2) ?> MB
            <br>

            Uploaded:
            <?= htmlspecialchars($row['uploaded_at']) ?>
            <br><br>

            <!-- 6. እንደ extension የተለየ preview ማሳየት -->

            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) { ?>

                <img
                    src="<?= htmlspecialchars($file_url) ?>"
                    alt="Uploaded image"
                    width="200"
                >

            <?php } elseif ($ext === 'pdf') { ?>

                <p>
                    PDF:
                    <a href="<?= htmlspecialchars($file_url) ?>" target="_blank">
                        Open PDF
                    </a>
                </p>

            <?php } elseif (in_array($ext, ['mp3', 'wav'], true)) { ?>

                <audio controls>
                    <source src="<?= htmlspecialchars($file_url) ?>">
                    Your browser does not support audio.
                </audio>

            <?php } elseif (in_array($ext, ['mp4', 'webm'], true)) { ?>

                <video controls width="300">
                    <source src="<?= htmlspecialchars($file_url) ?>">
                    Your browser does not support video.
                </video>

            <?php } else { ?>

                <a href="<?= htmlspecialchars($file_url) ?>" target="_blank">
                    Open / Download File
                </a>

            <?php } ?>

            <br><br>

            <!-- 7. ሌሎች ገጾችን በID መጥራት -->
            <a href="view.php?id=<?= (int)$row['id'] ?>">
                View Details
            </a>

            <a href="edit.php?id=<?= (int)$row['id'] ?>">
                Rename File
            </a>

            <a href="delete.php?id=<?= (int)$row['id'] ?>">
                Delete File
            </a>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>No Files Found!</p>

<?php } ?>

</body>
</html>