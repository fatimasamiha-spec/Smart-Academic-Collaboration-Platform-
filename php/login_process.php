<?php

session_start();

include "db.php";


$userEmail = trim($_POST["email"]);
$userPassword = $_POST["password"];


$searchUser = "SELECT * FROM users WHERE email = '$userEmail'";

$result = $conn->query($searchUser);

if ($result->num_rows == 1) {

    $student = $result->fetch_assoc();

    
    if (password_verify($userPassword, $student["password"])) {

        $_SESSION["student_id"] = $student["id"];
        $_SESSION["student_name"] = $student["full_name"];
        $_SESSION["student_email"] = $student["email"];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "<h2>Login Failed</h2>";
        echo "<p>The password you entered is incorrect.</p>";
        echo "<a href='../login.php'>Try Again</a>";

    }

} else {

    echo "<h2>Account Not Found</h2>";
    echo "<p>No account is registered with this email address.</p>";
    echo "<a href='../register.php'>Create an Account</a>";

}

$conn->close();

?>