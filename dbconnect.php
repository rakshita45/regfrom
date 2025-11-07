<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "online_registration_db"; // ✅ your real database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
