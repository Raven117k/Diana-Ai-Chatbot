<?php
$host = "localhost"; // replace with your actual host
$user = "root";     // your InfinityFree DB username
$pass = "";
$dbname = "project_diana";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
