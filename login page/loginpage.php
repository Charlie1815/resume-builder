<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Login Page</title>
</head>
<body >

    <div class="main">
        <form method="post" action="login.php" onsubmit="return validateForm()">
            <h1>Sign in</h1>
            <p><input type="text" required placeholder="Email Address" name="email" id="email">
                <input type="password" required placeholder="Password" name="pass"></p>
                <p id="email_error"></p>
            <p id="error" style="color: red; display: <?php echo isset($_SESSION['error']) ? 'block':'none'; ?>;">
                <?php if(isset($_SESSION['error'])){
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                }
                ?>
            <p><button type="submit" name="login" class="bluebutton">Next</button></p>
            </p>
        </form>
        <p class="border">Email a sign in link</p>
    

    
        <br>
    <hr class="firsthr"><span class="textor">or</span><hr class="secondhr">
    <h4 class="text"> To use any Social media accounts or Google account use these options below</h4>


    
    
        
        <p class="border"><img src="img/instagram.png">Continue with Instagram</p>
        
        <p class="border"><img src="img/facebook.png">Continue with Facebook</p>
        
        <p class="border"><img src="img/google.png">Continue with Google</p>
        
        <p class="border"><img src="img/twitter.png">Continue with Twitter</p>
        <br>
        Need an account? <u><a href="register.html">Sign Up</a></u>
        

        <script>
           function validateForm() {
    // validate email
    var email = document.getElementById("email").value;
    var emailRegex = /^[a-zA-Z0-9._-]+@gmail.com$/;
    var email_error = document.getElementById("email_error");
    if (!emailRegex.test(email)) {
        email_error.innerHTML = "Error: Please enter a valid gmail address.";
        return false;
    } else {
        email_error.innerHTML = "";
    }
    return true;
}
        </script>

</div>
</body>
</html>