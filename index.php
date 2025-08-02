<?php
$host = "DB-Public-IP";
$user = "appuser";
$password = "Pass";
$dbname = "employee_db";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$result = mysqli_query($conn, "SELECT * FROM employees");

echo "<h1>Employee List</h1>";
echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Role</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>".$row['id']."</td><td>".$row['name']."</td><td>".$row['role']."</td></tr>";
}
echo "</table>";

mysqli_close($conn);
?>
