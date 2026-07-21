<?php

session_start();

include "db.php";


$userEmail = trim($_POST["email"]);


$findUser = "SELECT * FROM users WHERE email = '$userEmail'";

$result = $conn->query($findUser);

if ($result->num_rows == 1) {

    
    $_SESSION["reset_email"] = $userEmail;

    
    header("Location: ../change-password.php");
    exit();

} else {

    echo "<h2>Email Not Found</h2>";

    echo "<p>No account is registered with this email address.</p>";

    echo "<br>";

    echo "<a href='../forgot-password.php'>Try Again</a>";

}

$conn->close();

?>