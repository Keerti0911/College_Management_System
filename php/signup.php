<?php
include "connection.php";

// Allow only POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/signup.html");
    exit();
}

// Collect and sanitize input
$username = trim($_POST["fname"] ?? '');
$password = $_POST["passwd"] ?? '';
$regno    = trim($_POST["regno"] ?? '');
$email    = trim($_POST["emailId"] ?? '');

// Validate input
if ($username === '' || $password === '' || $regno === '' || $email === '') {
    die("All fields are required.");
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check if reg_no already exists
$check = mysqli_prepare($conn, "SELECT id FROM student WHERE reg_no = ?");
mysqli_stmt_bind_param($check, "s", $regno);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    die("Registration number already exists.");
}
mysqli_stmt_close($check);

// Insert data
$sql = "INSERT INTO student (reg_no, username, passwd, email, is_registered)
        VALUES (?, ?, ?, ?, 0)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ssss", $regno, $username, $hashedPassword, $email);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: ../pages/signin.html");
    exit();
} else {
    die("Insert failed: " . mysqli_error($conn));
}
?>
