<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Smart Academic Collaboration Platform</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

    <div class="auth-page">

        <div class="auth-card">

            <h2>Create Your Account</h2>

            <p>

                Join SmartCollab and start collaborating with your classmates.

            </p>

            <form action="php/register_process.php" method="POST">

                <label for="full_name">

                    Full Name

                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                >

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

                <label for="student_id">

                    Student ID

                </label>

                <input
                    type="text"
                    id="student_id"
                    name="student_id"
                    placeholder="Enter your student ID"
                    required
                >

                <label for="department">

                    Department

                </label>

                <input
                    type="text"
                    id="department"
                    name="department"
                    placeholder="Example: CSE"
                    required
                >

                <label for="semester">

                    Semester

                </label>

                <input
                    type="text"
                    id="semester"
                    name="semester"
                    placeholder="Example: 7th"
                    required
                >

                <label for="phone">

                    Phone Number

                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="01XXXXXXXXX"
                    required
                >

                <label for="password">

                    Create Password

                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

                <label for="confirm_password">

                    Confirm Password

                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    required
                >

                <button type="submit">

                    Create Account

                </button>

            </form>

            <div class="extra-links">

                <p>

                    Already have an account?

                    <a href="login.php">

                        Sign In

                    </a>

                </p>

                <p>

                    <a href="index.html">

                        Return to Home

                    </a>

                </p>

            </div>

        </div>

    </div>

</body>

</html>