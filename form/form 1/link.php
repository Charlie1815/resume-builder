<?php
session_start();
if(isset($_POST['submit'])){
    $_SESSION['fname'] = $_POST['fname'];
    $_SESSION['lname'] = $_POST['lname'];
    $_SESSION['phonenumber'] = $_POST['phonenumber'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['address'] = $_POST['address'];
    
    $_SESSION['linkedin'] = $_POST['linkedin'];
    $_SESSION['certi'] = $_POST['certi'];

    if (isset($_FILES['image'])) {
        $file_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($file_tmp, "tempelates\resume tempelate\index.php" . $_FILES['image']['name']);
        $_SESSION['image'] = "uploaded_images/".$_FILES['image']['name'];
    }

}
?>