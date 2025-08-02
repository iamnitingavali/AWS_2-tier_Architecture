<?php
$host = "DB-Public-IP"; //go your EC2 there is ip  
$user = "appuser";
$password = "Pass";
$dbname = "employee_db";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully!";
?>
