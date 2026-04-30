<?php
$servername = "localhost";
$username = "root";
$password = "12345";
$database = "users";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database, 3307);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully <br>";
?>