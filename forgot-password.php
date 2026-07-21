<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Smart Academic Collaboration Platform</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

    <div class="auth-page">

        <div class="auth-card">

            <h2>Forgot Your Password?</h2>

            <p>

                Enter your registered university email.
                If your account exists, you will be able to create a new password.

            </p>

            <form action="php/forgot_password_process.php" method="POST">

                <label for="email">

                    University Email

                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@university.edu"
                    required
                >

                <button type="submit">

                    Continue

                </button>

            </form>

            <div class="extra-links">

                <p>

                    Remember your password?

                    <a href="login.php">

                        Login

                    </a>

                </p>

                <p>

                    <a href="change-password.php">

                        Change Password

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