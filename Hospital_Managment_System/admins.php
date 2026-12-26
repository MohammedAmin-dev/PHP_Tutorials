<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$sql = "SELECT * FROM Admins ORDER BY Id DESC";
$resultofall = $conn->query($sql);

$invalid  = '';
$notfound = '';
$found    = null;

if (isset($_POST['submit'])) {

    $search = trim($_POST['search']);

    if (!empty($search)) {

        if (ctype_digit($search)) {

            $sql  = "SELECT * FROM Admins WHERE Id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $found = $result->fetch_assoc();
            } else {
                $notfound = "No Admin Found With This ($search) ID";
            }

        } else {
            $invalid = "Please Enter a Valid ID";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admins</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
    <a href="display.php">Back</a>
</nav>

<h1 class="page-title">System Admins</h1>

<div class="search-card">
    <h3>Search Admins By ID</h3>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($notfound); ?></p>

    <form method="post">
        <input type="search" name="search" placeholder="Enter Admin Id" required>
        <br>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php if ($found): ?>
    <div class="search-result">
        Id:- <?php echo htmlspecialchars($found['Id']); ?><br>
        Username:- <?php echo htmlspecialchars($found['Username']); ?><br>
        Email:- <?php echo htmlspecialchars($found['Email']); ?><br>
        Reg_Date:- <?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($found['Reg_Date']))); ?>
    </div>
    <?php endif; ?>

    <a class="btn btn-block" href="admin_add.php">+ Add New Admin</a>
</div>

<div class="table-wrapper">
    <table>
        <tr>
            <th>Id</th>
            <th>Username</th>
            <th>Email</th>
            <th>Reg_Date</th>
            <th>Operation</th>
        </tr>

        <?php if ($resultofall->num_rows > 0): ?>
            <?php while ($row = $resultofall->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['Id']); ?></td>
                <td><?php echo htmlspecialchars($row['Username']); ?></td>
                <td><?php echo htmlspecialchars($row['Email']); ?></td>
                <td><?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($row['Reg_Date']))); ?></td>
                <td class="actions-cell">
                    <a class="btn update-btn" href="admin_update.php?updateid=<?php echo (int)$row['Id']; ?>">Update</a>
                    <?php if ((int)$row['Id'] !== (int)$_SESSION['admin_id']): ?>
                    <a class="btn delete-btn" href="admin_delete.php?deleteid=<?php echo (int)$row['Id']; ?>"
                       onclick="return confirm('Delete this admin?');">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No Admins Found!</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
