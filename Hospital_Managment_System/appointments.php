<?php
session_start();
include('conn.php');

if (!isset($_SESSION['admin'])) {
    header('location:admin.php');
    exit();
}

$sql = "SELECT * FROM Appointments ORDER BY Reg_Date DESC";
$resultofall = $conn->query($sql);

$invalid  = '';
$notfound = '';
$found    = null;

if (isset($_POST['submit'])) {

    $search = trim($_POST['search']);

    if (!empty($search)) {

        if (ctype_digit($search)) {

            $sql  = "SELECT * FROM Appointments WHERE P_CardNo=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows >= 1) {
                $found = $result->fetch_assoc();
            } else {
                $notfound = "No Appointment Found With This ($search) Card No";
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
    <title>Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="nav">
    <a href="logout.php">Logout</a>
    <a href="display.php">Back</a>
</nav>

<h1 class="page-title">Appointment Requests</h1>

<div class="search-card">
    <h3>Search Appointments By Card No</h3>

    <p class="msg-error"><?php echo htmlspecialchars($invalid); ?></p>
    <p class="msg-error"><?php echo htmlspecialchars($notfound); ?></p>

    <form method="post">
        <input type="search" name="search" placeholder="Enter Card No" required>
        <br>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php if ($found): ?>
    <div class="search-result">
        P_CardNo:- <?php echo htmlspecialchars($found['P_CardNo'] ?? 'Walk-in'); ?><br>
        P_Name:- <?php echo htmlspecialchars($found['P_Name']); ?><br>
        Specialities:- <?php echo htmlspecialchars($found['Specialities']); ?><br>
        Description:- <?php echo htmlspecialchars($found['Description']); ?><br>
        Reg_Date:- <?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($found['Reg_Date']))); ?>
    </div>
    <?php endif; ?>
</div>

<div class="table-wrapper">
    <table>
        <tr>
            <th>P_CardNo</th>
            <th>P_Name</th>
            <th>Specialities</th>
            <th>Description</th>
            <th>Reg_Date</th>
            <th>Operation</th>
        </tr>

        <?php if ($resultofall->num_rows > 0): ?>
            <?php while ($row = $resultofall->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['P_CardNo'] ?? 'Walk-in'); ?></td>
                <td><?php echo htmlspecialchars($row['P_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['Specialities']); ?></td>
                <td><?php echo htmlspecialchars($row['Description']); ?></td>
                <td><?php echo htmlspecialchars(date('h:i a l/m/y', strtotime($row['Reg_Date']))); ?></td>
                <td class="actions-cell">
                    <a class="btn delete-btn"
                       href="appointment_delete.php?regdate=<?php echo urlencode($row['Reg_Date']); ?>"
                       onclick="return confirm('Delete this appointment request?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No Appointment Requests Found!</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
