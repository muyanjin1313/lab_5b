<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "Lab_5b";
$port = 3307; // Change to 3306 if your XAMPP MySQL runs on the default port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>