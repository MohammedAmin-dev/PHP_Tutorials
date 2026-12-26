<?php
$folder ='Uploads/';
if(is_dir($folder))
{
 $files = scandir($folder);
}
else{
$files=[];
mkdir($folder);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Page</title>

    <style>
        body {
            color: darkblue;
            font-family: Georgia;
            font-size: large;
            font-weight: bold;
        }

        th {
            background: black;
            color: white;
        }

        td, th {
            padding: 10px;
        }
    </style>
</head>
<body>

<h1>Uploaded Files</h1>
	  <a href='operations.php'>View Uploaded Files</a>
	  <br>

<table border="1">
    <tr>
        <th>File Name</th>
        <th>File Type</th>
        <th>File Size</th>
    </tr>

    <?php foreach ($files as $file) { ?>

        <?php
        if ($file === '.' || $file === '..') {
            continue;
        }

        $path = $folder . '/' . $file;

       // if (!is_file($path)) {
          //  continue; }

        $type = pathinfo($file, PATHINFO_EXTENSION);
        $size = filesize($path);
        ?>

        <tr>
            <td>
                <a href="<?= htmlspecialchars($folder . '/' . rawurlencode($file)) ?>"
                   target="_blank">
                    <?= htmlspecialchars($file) ?>
                </a>
            </td>

            <td>.<?= htmlspecialchars($type) ?></td>

            <td><?= round($size / 1024, 2) ?> KB</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
//qiestion 1 by the way plse see my practice dog
Uploads/
├── photo.jpg
├── doc.pdf
└── song.mp3
it will print 5 files including . (current sirectory)and (.. parent directory)
$files = [
    '.',
    '..',
    'doc.pdf',
    'photo.jpg',
    'song.mp3'
];

//question 2
its not abug its real work
so 
i can fremove those . by diffrent ways
way 1 :-
<?php
$files = scandir('Uploads');

foreach ($files as $file) {
    if ($file === '.' || $file === '..') {
        continue;
    }

    echo $file . '<br>';
}

way 2 array_diff
<?php
$files = scandir('Uploads');

$files = array_diff($files, ['.', '..']);

foreach ($files as $file) {
    echo $file . '<br>';
}

//question 3
when iuse glob
it can return fullpath not name only like scandir()
[
    'Uploads/doc.pdf',
    'Uploads/photo.jpg',
    'Uploads/song.mp3'
]
//plese answer those my 
users.php?id=7&page=2 ውስጥ $_GET['page'] ምን ይመልሳል?
2. scandir() ለምን . እና .. ያካትታል?
3. glob('Uploads/*.pdf') እና scandir('Uploads') መካከል ዋናው ልዩነት ምንድን ነው?
4. ለምን የuser መረጃን በHTML ውስጥ ከማሳየት በፊት htmlspecialchars() እንጠቀማለን?
5. ለምን user ሲሰረዝ GET ከመጠቀም ይልቅ POST እንመርጣለን?
እነዚህን ከመለስክ በኋላ መልሶችህን እመረምራለሁ፤ ከዚያም ወደ next እንቀጥላለን።