<?php
include 'connection.php';
$sql = "select * from students";
$retrive = $conn -> query($sql);
if($retrive -> num_rows > 0)
{
 ?>
 <html>
 <table>
 <tr>
 <th>Id<th>
 <th>Name<th>
 <th>Department<th>
 <th>Reg_Date<th>
 </tr>
 <?php while($row = $retrive -> fetch_assoc()){?>
 <tr>
 <td><?=  $row['stud_id']; ?></td>
 <td><?= $row['name'] ?></td>
 <td><?= $row['department'] ?></td>
 <td><?=  $row['reg_date'] ?></td>
 </tr>
 
 <?php  }?>
 </table>
 </html>
 
 <?php
 
}else
{
echo 'No Registerd Students Yet!';
}
?>