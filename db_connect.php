<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "seenstore";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    $connection_error = "Connection failed: " . $conn->connect_error;
} else {
    $connection_error = null;
    $conn->set_charset("utf8mb4");
}
?>