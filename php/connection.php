<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset (recommended)
mysqli_set_charset($conn, "utf8mb4");
?>
