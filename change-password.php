<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create New Password | Smart Academic Collaboration Platform</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

    <div class="auth-page">

        <div class="auth-card">

            <h2>Set a New Password</h2>

            <p>

                Your identity has been verified.
                Please choose a new password for your account.

            </p>

            <form action="php/change_password_process.php" method="POST">

                <label for="newPassword">

                    New Password

                </label>

                <input
                    type="password"
                    id="newPassword"
                    name="new_password"
                    placeholder="Create a new password"
                    required
                >

                <label for="confirmPassword">

                    Confirm Password

                </label>

                <input
                    type="password"
                    id="confirmPassword"
                    name="confirm_password"
                    placeholder="Re-enter your new password"
                    required
                >

                <button type="submit">

                    Update Password

                </button>

            </form>

            <div class="extra-links">

                <p>

                    <a href="login.php">

                        Back to Login

                    </a>

                </p>

                <p>

                    <a href="index.html">

                        Back to Home

                    </a>

                </p>

            </div>

        </div>

    </div>

</body>

</html>