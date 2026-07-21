<?php

session_start();

if (!isset($_SESSION["student_id"])) {

    header("Location: login.php");
    exit();

}

include "php/db.php";

$studentId = $_SESSION["student_id"];

$sql = "SELECT * FROM users WHERE id='$studentId'";

$result = $conn->query($sql);

if ($result->num_rows == 1) {

    $student = $result->fetch_assoc();

} else {

    echo "User information not found.";
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <h2>My Profile</h2>

        <p>Your personal information stored in SmartCollab.</p>

        <hr><br>

        <p><strong>Full Name:</strong><br>
        <?php echo $student["full_name"]; ?></p>

        <br>

        <p><strong>Student ID:</strong><br>
        <?php echo $student["student_id"]; ?></p>

        <br>

        <p><strong>Email:</strong><br>
        <?php echo $student["email"]; ?></p>

        <br>

        <p><strong>Department:</strong><br>
        <?php echo $student["department"]; ?></p>

        <br>

        <p><strong>Semester:</strong><br>
        <?php echo $student["semester"]; ?></p>

        <br>

        <p><strong>Phone:</strong><br>
        <?php echo $student["phone"]; ?></p>

        <br>

        <p><strong>Joined On:</strong><br>
        <?php echo $student["created_at"]; ?></p>

        <br>

        <a href="edit_profile.php">

    <button>

        Edit Profile

    </button>

</a>

<br><br>

<a href="php/dashboard.php">

    <button>

        Back to Dashboard

    </button>

</a>
    </div>

</div>

</body>

</html>