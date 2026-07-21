<?php

session_start();

if (!isset($_SESSION["student_name"])) {

    header("Location: ../login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css?v=3">

</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <h2 class="dashboard-title">

            Welcome, <?php echo $_SESSION["student_name"]; ?>!

        </h2>

        <p>

            Manage your academic activities from your personal dashboard.

        </p>

        <div class="dashboard-grid">

            <a href="../study_materials.php" class="dashboard-card">
                📚<br><br>Study Materials
            </a>

            <a href="../project_teams.php" class="dashboard-card">
                👥<br><br>Project Teams
            </a>

            <a href="../study_sessions.php" class="dashboard-card">
                📅<br><br>Study Sessions
            </a>

            <a href="../profile.php" class="dashboard-card">
                👤<br><br>My Profile
            </a>

            <a href="../upload_notes.php" class="dashboard-card">
                📂<br><br>Upload Notes
            </a>

            <a href="../download_notes.php" class="dashboard-card">
                📥<br><br>Download Notes
            </a>

            <a href="../notifications.php" class="dashboard-card">
                🔔<br><br>Notifications
            </a>

            <a href="../settings.php" class="dashboard-card">
                ⚙️<br><br>Settings
            </a>

        </div>

        <a href="logout.php">

            <button class="logout-btn">

                Logout

            </button>

        </a>

    </div>

</div>

</body>

</html>