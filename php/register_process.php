<?php

session_start();

include "db.php";

// Get data from the registration form
$full_name = trim($_POST["full_name"]);
$email = trim($_POST["email"]);
$student_id = trim($_POST["student_id"]);
$department = trim($_POST["department"]);
$semester = trim($_POST["semester"]);
$phone = trim($_POST["phone"]);
$password = $_POST["password"];
$confirm_password = $_POST["confirm_password"];


if ($password != $confirm_password) {

    echo "<h2>Passwords Do Not Match</h2>";
    echo "<p>Please enter the same password in both fields.</p>";
    echo "<a href='../register.php'>Go Back</a>";
    exit();

}

// Check if the email already exists
$checkEmail = "SELECT * FROM users WHERE email='$email'";

$result = $conn->query($checkEmail);

if ($result->num_rows > 0) {

    echo "<h2>Email Already Registered</h2>";
    echo "<p>Please use another email address.</p>";
    echo "<a href='../register.php'>Go Back</a>";
    exit();

}

// Encrypt the password
$encryptedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert the new student into the database
$sql = "INSERT INTO users
(full_name, email, student_id, department, semester, phone, password)
VALUES
('$full_name', '$email', '$student_id', '$department', '$semester', '$phone', '$encryptedPassword')";

if ($conn->query($sql) === TRUE) {

    echo "<h2>Registration Successful!</h2>";
    echo "<p>Your account has been created successfully.</p>";
    echo "<a href='../login.php'>Login Now</a>";

} else {

    echo "<h2>Registration Failed</h2>";
    echo "<p>" . $conn->error . "</p>";

}

$conn->close();

?>