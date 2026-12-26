<?php
// =====================================================================
// dashboard.php - protected page: only a logged-in admin may see the member list.
// ማስታወሻ: login ያላደረገ ሰው ወደ login.php ይመለሳል።
// Legend: [NOTE] = explanation | [OPEN ..] = still on your carry-forward list (hint only) | [THINK] = question for you
// =====================================================================
// [NOTE] The session must be started on EVERY page that reads $_SESSION.
session_start();
// [THINK] connection.php runs before the login check, so even a visitor who is redirected opens a
//         database connection. Is that necessary?
include_once __DIR__ .'/connection.php';
// [NOTE] The gate (authentication): does this visitor's session contain an 'admin' entry?
//        Only login.php creates it, after password_verify() succeeded. With one admin, presence is enough;
//        once you have roles you must also check WHICH role (authorization).
if(!isset($_SESSION['admin']))
{
  // [NOTE] Send the visitor to the login page.
  header('location: login.php');
  // [NOTE] exit() stops the script. Without it PHP would still build the whole page: a client that ignores
  //        redirects (curl) could read the member list, and any action code would still run.
  exit();
}
?>

<!DOCTYPE html>
<html lang='en'>
   <head>
      <meta charset='utf-8'>
      <meta name="viewport" content="width=device-width,
      initial-scale=1">
      <title>Admin Dashboard</title>
	  <link rel='stylesheet' type='text/css' href='style.css'>
  </head>
     <body>
	 <div class='head'>
	 <div class='nav'>
	 <!-- [NOTE] Logout is a plain link (GET). That is fine for logout; destructive actions (delete) should use POST. -->
	 <a  style='color:white;' href='logout.php'>Logout</a>
	 </div>
	 </div>
	    <div class='welcome'>
		<?php
		// [NOTE] Session text is escaped with htmlspecialchars() before it is printed (output escaping).
		echo '<h1>Welcome Back 👋👏!! ' .
     htmlspecialchars($_SESSION['admin']) .
     '</h1>';
		echo '<h2>Role : Supper Admin</h2>';
		
		?>
		
		</div>
		<h1>Registerd Members</h1>
		<?php 
		  // [NOTE] This query contains no user input, so query() is safe here. With user input use prepare().
		  $sql = 'select * from members';
		  // [NOTE] query() returns a mysqli_result, or false on failure (classic mode).
		  $r = $conn -> query($sql);
		  // [OPEN E10] If $r were false, what would $r->num_rows do? (On PHP 8.1+ the exception would be thrown
		  //           one line earlier.) Where does this ask for a check?
		  if($r -> num_rows > 0){
		  //E10 iam just checked  > 0...
		  
		  ?>
	 <table border='1'>
	 <tr>
	 <th>Member_ID</th>
	 <th>Name</th>
	 <th>E-mail</th>
	 <th>Phone</th>
	 <th>Reg_Date</th>
	 </tr>
	 <!-- [NOTE] while ($user = $r->fetch_assoc()): the assignment runs every round. fetch_assoc() returns the next row -->
	 <!--        (an array = true) and NULL when no rows are left (= false), so the loop stops by itself. -->
	 <?php while($user = $r -> fetch_assoc()) {  ?>
	 <tr>
	 <!-- [NOTE] Every value that came from a visitor is escaped with htmlspecialchars(). This stops stored XSS -->
	 <!--        (for example a member name that contains a script tag). -->
	 <td><?= htmlspecialchars($user['member_id']);   ?></td>
	 <td><?= htmlspecialchars($user['full_name']);   ?></td>
	 <td><?= htmlspecialchars($user['email']);   ?></td>
	 <td><?= htmlspecialchars($user['phone']);   ?></td>
	 <!-- [THINK] strtotime() reads the database text using PHP's timezone (Africa/Addis_Ababa), but the SQL dump -->
	 <!--        says time_zone +00:00. In which timezone is the stored time really written? -->
	 <td><?= date('h:i a l/m/y',strtotime($user['registerd_at'])) ;   ?></td>
	 <!-- [OPEN N1] The next line is plain text OUTSIDE any PHP tag. What does the browser do with it, and how many times? -->
	 //iam just egnore to set htmlspecialchars in the time and date becuse timstamp comes from database not from users!!
	 </tr>
	 
	 
	 <?php
	 // [NOTE] These two closing braces end the while loop and the `if` (rows exist).
	 }
	 }
		  // [NOTE] else = zero members were found.
		  else
		  {
		    echo 'No Registerd Members Found!';
		  }
		  ?>
		  <!-- [OPEN E11] Trace the HTML that is sent when there are 0 members. Is a table ever opened? Then what does this line close? -->
		  </table>
     </body>
</html>