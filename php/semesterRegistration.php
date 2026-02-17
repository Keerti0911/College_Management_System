<?php
include "connection.php";
session_start();

// Validate session exists
if (!isset($_SESSION['var'])) {
    header("Location: ../pages/signin.html");
    exit();
}

$regno = $_SESSION['var'];

// Allow only POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/semesterRegistration.html");
    exit();
}

// Get POST data
$phoneNo     = isset($_POST["phoneNo"]) ? trim($_POST["phoneNo"]) : "";
$branch      = isset($_POST["branch"]) ? trim($_POST["branch"]) : "";
$currentYear = isset($_POST["currentYear"]) ? trim($_POST["currentYear"]) : "";
$gender      = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
$feePaid     = isset($_POST["feePaid"]) ? 1 : 0;

// Validate required fields
if (empty($phoneNo) || empty($branch) || empty($currentYear) || empty($gender)) {
    include "../pages/dummyError.html";
    exit();
}

// Validate phone number
if (!preg_match('/^[0-9]{10}$/', $phoneNo)) {
    include "../pages/dummyError.html";
    exit();
}

// Validate year
if (!in_array($currentYear, ['1', '2', '3', '4'])) {
    include "../pages/dummyError.html";
    exit();
}

// Validate gender
if (!in_array($gender, ['M', 'F'])) {
    include "../pages/dummyError.html";
    exit();
}

// Prepare SQL
$sql = "UPDATE student 
        SET phone_no=?, branch=?, present_year=?, gender=?, fee_paid=?, is_registered='1' 
        WHERE reg_no=?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error");
}

// ✅ Correct parameter order
mysqli_stmt_bind_param(
    $stmt,
    "ssisis",
    $phoneNo,
    $branch,
    $currentYear,
    $gender,
    $feePaid,
    $regno
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: ../pages/dashboard.html");
    exit();
} else {
    include "../pages/dummyError.html";
}