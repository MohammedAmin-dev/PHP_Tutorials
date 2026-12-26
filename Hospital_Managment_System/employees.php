<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$sql = "SELECT * FROM Employees ORDER BY E_Id DESC";
$resultofall = $conn->query($sql);

$invalid  = '';
$notfound = '';
$found    = null;

if (isset($_POST['submit'])) {

    $search = trim($_POST['search']);

    if (!empty($search)) {

        if (ctype_digit($search)) {

            $sql  = "SELECT * FROM Employees WHERE E_Id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $found = $result->fetch_assoc();
            } else {
                $notfound = "No Employee Found With This ($search) ID";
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
    <title>Employees</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
    <a href="display.php">Back</a>
</nav>

<h1 class="page-title">Hospital Employees</h1>

<div class="search-card">
    <h3>Search Employees By ID</h3>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($notfound); ?></p>

    <form method="post">
        <input type="search" name="search" placeholder="Enter Employee Id" required>
        <br>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php if ($found): ?>
    <div class="search-result">
        E_Id:- <?php echo htmlspecialchars($found['E_Id']); ?><br>
        E_Name:- <?php echo htmlspecialchars($found['E_Name']); ?><br>
        E_Email:- <?php echo htmlspecialchars($found['E_Email']); ?><br>
        E_PhoneNo:- <?php echo htmlspecialchars($found['E_PhoneNo']); ?><br>
        Department:- <?php echo htmlspecialchars($found['Department']); ?><br>
        Reg_Date:- <?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($found['Reg_Date']))); ?>
    </div>
    <?php endif; ?>

    <a class="btn btn-block" href="employee_add.php">+ Add New Employee</a>
</div>

<div class="table-wrapper">
    <table>
        <tr>
            <th>E_Id</th>
            <th>E_Name</th>
            <th>E_Email</th>
            <th>E_PhoneNo</th>
            <th>Department</th>
            <th>Reg_Date</th>
            <th>Operation</th>
        </tr>

        <?php if ($resultofall->num_rows > 0): ?>
            <?php while ($row = $resultofall->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['E_Id']); ?></td>
                <td><?php echo htmlspecialchars($row['E_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['E_Email']); ?></td>
                <td><?php echo htmlspecialchars($row['E_PhoneNo']); ?></td>
                <td><?php echo htmlspecialchars($row['Department']); ?></td>
                <td><?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($row['Reg_Date']))); ?></td>
                <td class="actions-cell">
                    <a class="btn update-btn" href="employee_update.php?updateid=<?php echo (int)$row['E_Id']; ?>">Update</a>
                    <a class="btn delete-btn" href="employee_delete.php?deleteid=<?php echo (int)$row['E_Id']; ?>"
                       onclick="return confirm('Delete this employee?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No Employees Found!</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
