<?php

include_once('connect.php');
if(isset($_POST['reg']))
{
    if(!empty($_POST['fn']) && ($_POST['ln']) && ($_POST['pass1'])&& ($_POST['pass2'])&& ($_POST['email']))
    {
        $fn=$_POST['fn'];
        $ln=$_POST['ln'];
        $email=$_POST['email'];
        $pass1=$_POST['pass1'];
        $pass2=$_POST['pass2'];

        if ($pass1==$pass2){
            if(mysqli_query($conn, "insert into info (First_Name, Last_Name, Email, Password) values ('$fn','$ln','$email','$pass1')"))
            {
                header("location: loginpage.php");
            }
            else
            {
                echo "Failed to save data to database.";
            }
        }
        else{
            echo "Error: Passwords do not match.";
        }
    }  
    else
    {
        echo "Error: Empty fields detected.";
    }
}
else
{
    echo "Error: No input data.";
}

?>
