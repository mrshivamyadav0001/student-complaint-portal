<!DOCTYPE html>
<html>
<head>
    <title>Register | College Complaint Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Register As</option>
            <option value="student">Student</option>
            <option value="faculty">Faculty</option>
        </select>

        <button name="register">Register</button>
        <p>Already registered? <a href="login.php">Login</a></p>
    </form>
</div>

</body>
</html>

<?php
include "db/database.php";

if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=$_POST['password'];
    $role=$_POST['role'];

    mysqli_query($conn,"INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','$pass','$role')");

    echo "<script>alert('Registered Successfully');</script>";
}
?>
