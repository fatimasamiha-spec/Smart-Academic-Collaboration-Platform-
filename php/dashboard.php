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

            <!-- Study Materials -->
            <a href="../study_materials.php" class="dashboard-card">

                📚<br><br>
                Study Materials

            </a>

            <!-- Upload Books -->
            <a href="../resource_share.php" class="dashboard-card">

                📤<br><br>
                Upload Books

            </a>

            <!-- Book Library -->
            <a href="../resources.php" class="dashboard-card">

                📖<br><br>
                Book Library

            </a>

            <!-- Book Requests -->
            <a href="../book_requests.php" class="dashboard-card">

                📚<br><br>
                Book Requests

            </a>

            <!-- Project Teams -->
            <a href="../project_teams.php" class="dashboard-card">

                👥<br><br>
                Project Teams

            </a>

            <!-- Study Sessions -->
            <a href="../study_sessions.php" class="dashboard-card">

                📅<br><br>
                Study Sessions

            </a>

            <!-- Assignment Tracker -->
            <a href="../assignment_tracker.php" class="dashboard-card">

                📝<br><br>
                Assignment Tracker

            </a>

            <!-- Discussion Forum -->
            <a href="../discussion_forum.php" class="dashboard-card">

                💬<br><br>
                Discussion Forum

            </a>

            <!-- Peer Tutoring -->
            <a href="../peer_tutoring.php" class="dashboard-card">

                🎓<br><br>
                Peer Tutoring

            </a>

            <!-- My Profile -->
            <a href="../profile.php" class="dashboard-card">

                👤<br><br>
                My Profile

            </a>

            <!-- Notifications -->
            <a href="../notifications.php" class="dashboard-card">

                🔔<br><br>
                Notifications

            </a>

            <!-- Settings -->
            <a href="../settings.php" class="dashboard-card">

                ⚙️<br><br>
                Settings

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