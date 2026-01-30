<?php
session_start();
include "db/database.php";

if(isset($_POST['submit'])){
    $name=$_SESSION['name'];
    $complaint=$_POST['complaint'];
    $suggestion=$_POST['suggestion'];

    mysqli_query($conn,"INSERT INTO complaints(student_name,complaint,suggestion)
    VALUES('$name','$complaint','$suggestion')");

    header("Location: thankyou.php");
}
?>
