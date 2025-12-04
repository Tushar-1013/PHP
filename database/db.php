<?php

$host = "localhost";   // your server
$user = "root";        // DB username
$pass = "";            // DB password (empty in XAMPP)
$dbname = "college_web_users";    // database name

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn){
    echo "<script>console.log('Connection Successfull')</script>";
}
// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
