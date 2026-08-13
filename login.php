<?php

session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";

    } else {

        $stmt = $conn->prepare("
            SELECT id, fullname, email, password, role
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                // Clear old session
                $_SESSION = array();

                // Store user information
                $_SESSION["user_id"] = (int)$user["id"];
                $_SESSION["fullname"] = $user["fullname"];
                $_SESSION["email"] = $user["email"];

                // Get role from database
                $role = strtolower(trim($user["role"] ?? "user"));

                $_SESSION["role"] = $role;

                // ADMIN LOGIN
                if ($role === "admin") {

                    header("Location: admin_dashboard.php");
                    exit();

                }

                // NORMAL USER LOGIN
                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Incorrect password.";

            }

        } else {

            $message = "No account found.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Parking Login</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f5;
}

.container {
    width: 90%;
    max-width: 420px;
    margin: 80px auto;
}

.card {
    background: white;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #0b3d2e;
}

h2 {
    color: #333;
}

label {
    display: block;
    margin-top: 18px;
    margin-bottom: 7px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    width: 100%;
    margin-top: 25px;
    padding: 13px;
    background: #0b3d2e;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #145c45;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 6px;
    margin: 15px 0;
}

.register {
    text-align: center;
    margin-top: 20px;
}

.register a {
    color: #0b3d2e;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>🚗 Smart Parking</h1>

<h2>Login</h2>

<?php if ($message !== ""): ?>

<div class="error">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>

<form method="POST" action="login.php">

<label>Email</label>

<input
    type="email"
    name="email"
    placeholder="Enter your email"
    required
>

<label>Password</label>

<input
    type="password"
    name="password"
    placeholder="Enter your password"
    required
>

<button type="submit">
    Login
</button>

</form>

<div class="register">

Don't have an account?

<a href="register.php">
Register
</a>

</div>

</div>

</div>

</body>

</html>