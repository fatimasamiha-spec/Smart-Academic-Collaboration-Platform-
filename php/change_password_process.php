<?php

session_start();

include "db.php";


if (!isset($_SESSION["reset_email"])) {

    header("Location: ../forgot-password.php");
    exit();

}

$userEmail = $_SESSION["reset_email"];

$newPassword = $_POST["new_password"];
$confirmPassword = $_POST["confirm_password"];


if ($newPassword != $confirmPassword) {

    echo "<h2>Password Mismatch</h2>";

    echo "<p>The passwords you entered do not match.</p>";

    echo "<br>";

    echo "<a href='../change-password.php'>Try Again</a>";

    exit();

}


$securePassword = password_hash($newPassword, PASSWORD_DEFAULT);


$updatePassword = "UPDATE users
SET password = '$securePassword'
WHERE email = '$userEmail'";

if ($conn->query($updatePassword) === TRUE) {

   
    unset($_SESSION["reset_email"]);

    echo "<h2>Password Updated Successfully!</h2>";

    echo "<p>Your password has been changed successfully.</p>";

    echo "<br>";

    echo "<a href='../login.php'>Login Now</a>";

} else {

    echo "<h2>Update Failed</h2>";

    echo "<p>Something went wrong while updating your password.</p>";

}

$conn->close();

?>