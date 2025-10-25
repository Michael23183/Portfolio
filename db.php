<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "portfolio";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
}

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>