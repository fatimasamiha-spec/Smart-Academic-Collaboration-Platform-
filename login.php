<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login | Smart Academic Collaboration Platform</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

    <div class="auth-page">

        <div class="auth-card">

            <h2>Welcome Back!</h2>

            <p>

                Sign in to continue exploring study resources,
                project collaborations, and academic activities.

            </p>

            <form action="php/login_process.php" method="POST">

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

                <label for="password">

                    Password

                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <button type="submit">

                    Login

                </button>

            </form>

            <div class="extra-links">

                <p>

                    <a href="forgot-password.php">

                        Forgot Password?
                    </a>

                </p>

                <p>

                    New to SmartCollab?

                    <a href="register.php">

                        Create an Account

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