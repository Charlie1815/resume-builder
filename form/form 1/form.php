<?php include 'link.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <form action="/tempelates\resume tempelate\index.php" method="POST" enctype="multipart/form-data">

        <input type="text" name="fname" required placeholder="First Name" >
        <input type="text" name="lname" required placeholder="Last Name">

        <input type="text" name="phonenumber" required placeholder="Your Phone number" >
        <input type="text" name="email" required placeholder="Your email">
        <input type="text" name="address" required placeholder="State, City" >
        <input type="text" name="linkedin" required placeholder="Linkedin username:- @abc" >

        <input type="text" name="certi" required placeholder=" Your Certifications" >

        <input type="file" name="image" id="imageinput" required>


        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>