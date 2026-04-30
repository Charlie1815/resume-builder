<?php
session_start();
include_once('connect.php');

if(isset($_POST['login'])){
    
    $email=$_POST['email'];
    $pass=$_POST['pass'];
   
    $result=mysqli_query($conn,"select * from info where Email='".$email."'AND Password='".$pass."' limit 1");
    
    if(mysqli_num_rows($result)==1){
        header('Location: /index.html');
    } else {
        $error = "Invalid Email or Password";
        $_SESSION['error'] = $error;
        header("Location: loginpage.php");
    }
}
?>