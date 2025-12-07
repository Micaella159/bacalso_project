<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bacalso_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Server error.");
}
?>
