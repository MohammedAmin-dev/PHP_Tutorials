<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$sql = "SELECT * FROM Doctors ORDER BY D_Id DESC";
$resultofall = $conn->query($sql);

$invalid  = '';
$notfound = '';
$found    = null;

if (isset($_POST['submit'])) {

    $search = trim($_POST['search']);

    if (!empty($search)) {

        if (ctype_digit($search)) {

            $sql  = "SELECT * FROM Doctors WHERE D_Id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $found = $result->fetch_assoc();
            } else {
                $notfound = "No Doctor Found With This ($search) ID";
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
    <title>Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
    <a href="display.php">Back</a>
</nav>

<h1 class="page-title">Available Doctors</h1>

<div class="search-card">
    <h3>Search Doctors By ID</h3>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($notfound); ?></p>

    <form method="post">
        <input type="search" name="search" placeholder="Enter Doctor Id" required>
        <br>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php if ($found): ?>
    <div class="search-result">
        D_Id:- <?php echo htmlspecialchars($found['D_Id']); ?><br>
        D_Name:- <?php echo htmlspecialchars($found['D_Name']); ?><br>
        D_Email:- <?php echo htmlspecialchars($found['D_Email']); ?><br>
        D_PhoneNo:- <?php echo htmlspecialchars($found['D_PhoneNo']); ?><br>
        D_Specialization:- <?php echo htmlspecialchars($found['D_Specialization']); ?><br>
        Reg_Date:- <?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($found['Reg_Date']))); ?>
    </div>
    <?php endif; ?>

    <a class="btn btn-block" href="doctor_add.php">+ Add New Doctor</a>
</div>

<div class="table-wrapper">
    <table>
        <tr>
            <th>D_Id</th>
            <th>D_Name</th>
            <th>D_Email</th>
            <th>D_PhoneNo</th>
            <th>D_Specialization</th>
            <th>Reg_Date</th>
            <th>Operation</th>
        </tr>

        <?php if ($resultofall->num_rows > 0): ?>
            <?php while ($row = $resultofall->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['D_Id']); ?></td>
                <td><?php echo htmlspecialchars($row['D_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['D_Email']); ?></td>
                <td><?php echo htmlspecialchars($row['D_PhoneNo']); ?></td>
                <td><?php echo htmlspecialchars($row['D_Specialization']); ?></td>
                <td><?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($row['Reg_Date']))); ?></td>
                <td class="actions-cell">
                    <a class="btn update-btn" href="doctor_update.php?updateid=<?php echo (int)$row['D_Id']; ?>">Update</a>
                    <a class="btn delete-btn" href="doctor_delete.php?deleteid=<?php echo (int)$row['D_Id']; ?>"
                       onclick="return confirm('Delete this doctor?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No Available Doctors Found!</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
