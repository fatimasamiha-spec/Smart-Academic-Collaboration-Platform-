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

    echo "User not found.";
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <h2>Edit Profile</h2>

        <p>

            Update your personal information.

        </p>

        <form action="php/update_profile.php" method="POST">

            <label>

                Full Name

            </label>

            <input
                type="text"
                name="full_name"
                value="<?php echo $student['full_name']; ?>"
                required
            >

            <label>

                Student ID

            </label>

            <input
                type="text"
                value="<?php echo $student['student_id']; ?>"
                readonly
            >

            <label>

                University Email

            </label>

            <input
                type="email"
                value="<?php echo $student['email']; ?>"
                readonly
            >

            <label>

                Department

            </label>

            <input
                type="text"
                name="department"
                value="<?php echo $student['department']; ?>"
                required
            >

            <label>

                Semester

            </label>

            <input
                type="text"
                name="semester"
                value="<?php echo $student['semester']; ?>"
                required
            >

            <label>

                Phone Number

            </label>

            <input
                type="text"
                name="phone"
                value="<?php echo $student['phone']; ?>"
                required
            >

            <button type="submit">

                Save Changes

            </button>

        </form>

        <div class="extra-links">

            <p>

                <a href="profile.php">

                    Back to Profile

                </a>

            </p>

        </div>

    </div>

</div>

</body>

</html>