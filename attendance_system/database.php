<?php
$host = "localhost";         // MySQL server
$user = "root";              // default XAMPP username
$pass = "";                  // default XAMPP password is empty
$dbname = "attendance_system";   // your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// check connection
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
