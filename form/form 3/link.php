<?php
session_start();
if(isset($_POST['submit'])){
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['altno'] = $_POST['altno'];

    $_SESSION['phonenumber'] = $_POST['phonenumber'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['address'] = $_POST['address'];

    $_SESSION['Profsumry'] = $_POST['Profsumry'];
    $_SESSION['certi'] = $_POST['certi'];
    $_SESSION['degree'] = $_POST['degree'];
    $_SESSION['schlname'] = $_POST['schlname'];
    $_SESSION['schladr'] = $_POST['schladr'];


}
?>