<?php
$sername = "localhost";
$username = "root";
$password = "";
$db ="first-test";

$conn = new mysqli($sername, $username, $password,$db);

// Check connection
if (!$conn) {
  die("Database Connection failed ");
}
// echo "Connected successfully";
?>