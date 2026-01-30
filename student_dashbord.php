<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Student Portal</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<form action="submit_complaint.php" method="POST">
    <textarea name="complaint" placeholder="Write your complaint" required></textarea>
    <textarea name="suggestion" placeholder="Give suggestion to college"></textarea>
    <button name="submit">Submit Report</button>
</form>

<a href="logout.php">Logout</a>
</div>

</body>
</html>
