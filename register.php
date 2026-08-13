<?php

include "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check if passwords match
    if ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "error";

    } else {

        // Check if email already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "An account with this email already exists.";
            $message_type = "error";

        } else {

            // Hash the password securely
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert the new user
            $stmt = $conn->prepare(
                "INSERT INTO users (fullname, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );

            if ($stmt) {

                $stmt->bind_param(
                    "ssss",
                    $fullname,
                    $email,
                    $phone,
                    $hashed_password
                );

                if ($stmt->execute()) {

                    $message = "Registration successful! You can now login.";
                    $message_type = "success";

                } else {

                    $message = "Registration failed: " . $stmt->error;
                    $message_type = "error";
                }

                $stmt->close();

            } else {

                $message = "Database error: " . $conn->error;
                $message_type = "error";
            }
        }

        $check->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Smart Parking System</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #222;
        }

        /* NAVIGATION */

        header {
            background: #0b3d2e;
            padding: 18px 7%;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #4ade80;
        }

        .home-btn {
            background: white;
            color: #0b3d2e !important;
            padding: 10px 20px;
            border-radius: 5px;
        }

        /* REGISTER SECTION */

        .register-section {
            min-height: calc(100vh - 75px);

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 50px 20px;
        }

        /* REGISTER CARD */

        .register-card {
            width: 100%;
            max-width: 500px;

            background: white;

            padding: 40px;

            border-radius: 12px;

            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.10);
        }

        .register-card h1 {
            text-align: center;

            color: #0b3d2e;

            margin-bottom: 10px;
        }

        .register-card .description {
            text-align: center;

            color: #666;

            margin-bottom: 30px;
        }

        /* MESSAGE */

        .message {
            padding: 12px;

            border-radius: 6px;

            margin-bottom: 20px;

            text-align: center;

            font-weight: bold;
        }

        .success {
            background: #e8f8ef;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* FORM */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            font-weight: bold;

            margin-bottom: 8px;

            color: #333;
        }

        .form-group input {
            width: 100%;

            padding: 13px;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 15px;

            outline: none;
        }

        .form-group input:focus {
            border-color: #16a34a;

            box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.1);
        }

        /* REGISTER BUTTON */

        .register-btn {
            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 6px;

            background: #16a34a;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;
        }

        .register-btn:hover {
            background: #15803d;
        }

        /* LOGIN LINK */

        .login-link {
            text-align: center;

            margin-top: 25px;

            color: #666;
        }

        .login-link a {
            color: #16a34a;

            text-decoration: none;

            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* FOOTER */

        footer {
            background: #0b3d2e;

            color: white;

            text-align: center;

            padding: 20px;
        }

        /* MOBILE */

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;

                gap: 15px;
            }

            .nav-links {
                gap: 15px;

                flex-wrap: wrap;

                justify-content: center;
            }

            .register-card {
                padding: 25px;
            }

        }

    </style>

</head>

<body>

    <!-- NAVIGATION -->

    <header>

        <nav class="navbar">

            <div class="logo">
                🚗 Smart Parking
            </div>

            <ul class="nav-links">

                <li>

                    <a href="index.php" class="home-btn">
                        Home
                    </a>

                </li>

            </ul>

        </nav>

    </header>


    <!-- REGISTRATION -->

    <section class="register-section">

        <div class="register-card">

            <h1>
                Create an Account
            </h1>

            <p class="description">
                Register to find and reserve your parking space.
            </p>


            <?php if ($message != ""): ?>

                <div class="message <?php echo $message_type; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <form action="" method="POST">

                <!-- FULL NAME -->

                <div class="form-group">

                    <label for="fullname">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="fullname"
                        name="fullname"
                        placeholder="Enter your full name"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>


                <!-- PHONE -->

                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        required
                    >

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="register-btn"
                >
                    Create Account
                </button>

            </form>


            <!-- LOGIN -->

            <p class="login-link">

                Already have an account?

                <a href="login.php">
                    Login here
                </a>

            </p>

        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            © 2026 Smart Parking System. All Rights Reserved.
        </p>

    </footer>

</body>

</html>
