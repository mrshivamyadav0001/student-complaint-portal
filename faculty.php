<?php
session_start();
include "db/database.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Faculty Portal</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Faculty Dashboard</h2>

<table>
<tr>
    <th>Student Name</th>
    <th>Complaint</th>
    <th>Suggestion</th>
</tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM complaints");
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['complaint']; ?></td>
    <td><?php echo $row['suggestion']; ?></td>
</tr>
<?php } ?>

</table>

<a href="logout.php">Logout</a>
</div>

</body>
</html>
