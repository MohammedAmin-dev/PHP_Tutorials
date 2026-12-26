<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$sql = "SELECT * FROM Patients ORDER BY P_Id DESC";
$resultofall = $conn->query($sql);

$invalid  = '';
$notfound = '';
$found    = null;

if (isset($_POST['submit'])) {

    $search = trim($_POST['search']);

    if (!empty($search)) {

        // Basic validation: search box must contain digits only,
        // since Card No is numeric
        if (ctype_digit($search)) {

            $sql  = "SELECT * FROM Patients WHERE P_CardNo=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $found = $result->fetch_assoc();
            } else {
                $notfound = "No Patient Found With This ($search) Card No";
            }

        } else {
            $invalid = "Please Enter a Valid Card No";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
    <a href="display.php">Back</a>
</nav>

<h1 class="page-title">Registered Patients</h1>

<div class="search-card">
    <h3>Search Patients By Card No</h3>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($notfound); ?></p>

    <form method="post">
        <input type="search" name="search" placeholder="Enter Card No" required>
        <br>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php if ($found): ?>
    <div class="search-result">
        P_CardNo:- <?php echo htmlspecialchars($found['P_CardNo']); ?><br>
        P_Name:- <?php echo htmlspecialchars($found['P_Name']); ?><br>
        P_Email:- <?php echo htmlspecialchars($found['P_Email']); ?><br>
        P_PhoneNo:- <?php echo htmlspecialchars($found['P_PhoneNo']); ?><br>
        Reg_Date:- <?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($found['Reg_Date']))); ?>
    </div>
    <?php endif; ?>

    <a class="btn btn-block" href="preg.php">+ Add New Patient</a>
</div>

<div class="table-wrapper">
    <table>
        <tr>
            <th>P_Id</th>
            <th>P_CardNo</th>
            <th>P_Name</th>
            <th>P_Email</th>
            <th>P_PhoneNo</th>
            <th>Reg_Date</th>
            <th>Operation</th>
        </tr>

        <?php if ($resultofall->num_rows > 0): ?>
            <?php while ($row = $resultofall->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['P_Id']); ?></td>
                <td><?php echo htmlspecialchars($row['P_CardNo']); ?></td>
                <td><?php echo htmlspecialchars($row['P_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['P_Email']); ?></td>
                <td><?php echo htmlspecialchars($row['P_PhoneNo']); ?></td>
                <td><?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($row['Reg_Date']))); ?></td>
                <td class="actions-cell">
                    <a class="btn update-btn" href="update.php?updateid=<?=  (int)$row['P_Id']; ?>">Update</a>
                    <a class="btn delete-btn" href="delete.php?deleteid=<?= (int)$row['P_Id']; ?>"
                       onclick="return confirm('Delete this patient?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No Registered Patients Found!</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
