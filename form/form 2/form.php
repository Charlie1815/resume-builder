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
    <form action="/tempelates\resume tempelate 2\simpletempelate.php" method="POST">

        <input type="text" name="name" required placeholder="Your Full Name" >
        <input type="text" name="phonenumber" required placeholder="Your Phone number" >
        <input type="text" name="altno" required placeholder="alternative number" >
        <input type="text" name="email" required placeholder="Your email">
        <input type="text" name="address" required placeholder="State, City" >


        <input type="text" name="Profsumry" required placeholder="Professional Summary" >
        <input type="text" name="degree" required placeholder=" Your degree" >
        <input type="text" name="schlname" required placeholder=" Your School Name" >
        <input type="text" name="schladr" required placeholder=" Your School Address" >
        <input type="text" name="certi" required placeholder=" Your Certifications" >




        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>