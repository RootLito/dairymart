<?php
$servername = "localhost";
$username = "root";
$password = "bf@r2025";
$db = "pms";

$conn = mysqli_connect($servername, $username, $password, $db);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";