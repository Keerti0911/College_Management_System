<?php
session_start();
include "connection.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $regno = $_POST["regno"];
    $password = $_POST["passwd"];

    // check user
    $sql = "SELECT * FROM student WHERE reg_no=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"s",$regno);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row["passwd"])){

            // store session
            $_SESSION["user_regno"] = $row["reg_no"];
            $_SESSION["username"] = $row["username"];

            // redirect to NEW dashboard
            header("Location: ../pages/dashboard.html");
            exit();

        } else {
            echo "Wrong password";
        }

    } else {
        echo "User not found";
    }
}
?>
