<?php
include "connection.php";
session_start();

// check login session
if(!isset($_SESSION["user_regno"])){
    header("Location: ../pages/signin.html");
    exit();
}

$regno = $_SESSION["user_regno"];

// get form data safely
$tname = $_POST["tname"] ?? '';
$qteaching = $_POST["qteaching"] ?? '';
$eteaching = $_POST["eteaching"] ?? '';
$pteaching = $_POST["pteaching"] ?? '';
$afeed = $_POST["afeed"] ?? '';

// escape inputs
$tname = mysqli_real_escape_string($conn,$tname);
$qteaching = mysqli_real_escape_string($conn,$qteaching);
$eteaching = mysqli_real_escape_string($conn,$eteaching);
$pteaching = mysqli_real_escape_string($conn,$pteaching);
$afeed = mysqli_real_escape_string($conn,$afeed);

// create table if not exists
$sql="CREATE TABLE IF NOT EXISTS feedback(
reg_no varchar(9),
teacher_name varchar(50),
quality int,
encourages int,
pace int,
feedback varchar(200)
)";
mysqli_query($conn,$sql);

// insert feedback
$sql2 = "INSERT INTO feedback(reg_no, teacher_name, quality, encourages, pace, feedback)
VALUES('$regno','$tname','$qteaching','$eteaching','$pteaching','$afeed')";

$result2 = mysqli_query($conn,$sql2);

if(!$result2){
    echo "Error submitting feedback: " . mysqli_error($conn);
}else{
    // redirect to NEW dashboard
    header("Location: ../pages/dashboard.html");
    exit();
}
?>
