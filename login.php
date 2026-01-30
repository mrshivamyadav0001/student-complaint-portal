<!DOCTYPE html>
<html>
<head>
    <title>Login | College Complaint Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>

<?php
session_start();
include "db/database.php";

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $query=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    $data=mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['name']=$data['name'];
        $_SESSION['role']=$data['role'];

        if($data['role']=="student"){
            header("Location: student_dashboard.php");
        } else {
            header("Location: faculty_dashboard.php");
        }
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>
