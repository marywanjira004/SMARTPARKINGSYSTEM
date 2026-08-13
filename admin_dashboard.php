<?php

session_start();
include "db.php";

/*
|--------------------------------------------------------------------------
| SMART PARKING ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

// Check that the user is logged in.
// Do NOT check user_id using if (!$user_id)
// because this account currently has ID 0.

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

$email = trim($_SESSION["email"]);

// Get the user directly using the email
$stmt = $conn->prepare("
    SELECT id, fullname, email, role
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    session_destroy();

    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

$stmt->close();


// Check administrator role
$role = strtolower(trim($user["role"]));

if ($role !== "admin") {

    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Access Denied</title>

        <style>

            body {
                font-family: Arial, sans-serif;
                background: #f4f7f5;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }

            .box {
                background: white;
                width: 90%;
                max-width: 500px;
                padding: 40px;
                text-align: center;
                border-radius: 12px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            }

            h1 {
                color: #b91c1c;
            }

            a {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 25px;
                background: #0b3d2e;
                color: white;
                text-decoration: none;
                border-radius: 6px;
            }

        </style>

    </head>

    <body>

        <div class='box'>

            <h1>Access Denied</h1>

            <p>
                Administrator access is required.
            </p>

            <p>
                Current role:
                <strong>" . htmlspecialchars($role) . "</strong>
            </p>

            <a href='logout.php'>
                Logout
            </a>

        </div>

    </body>
    </html>
    ";

    exit();
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Parking - Admin Dashboard</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f5;
}

/* HEADER */

header {
    background: #0b3d2e;
    color: white;
    padding: 18px 30px;

    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    margin: 0;
    font-size: 24px;
}

.logout {
    background: #dc2626;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
}

/* MAIN */

.container {
    width: 92%;
    max-width: 1200px;
    margin: 35px auto;
}

.welcome {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.welcome h2 {
    margin-top: 0;
    color: #0b3d2e;
}

/* CARDS */

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);

    text-decoration: none;
    color: #333;

    transition: 0.2s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.icon {
    font-size: 40px;
    margin-bottom: 10px;
}

.card h3 {
    margin: 10px 0;
    color: #0b3d2e;
}

.card p {
    color: #666;
}

/* ADMIN LABEL */

.admin {
    display: inline-block;
    background: #dcfce7;
    color: #166534;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
}

</style>

</head>

<body>

<header>

    <h1>🚗 Smart Parking Admin</h1>

    <a class="logout" href="logout.php">
        Logout
    </a>

</header>


<div class="container">


    <div class="welcome">

        <h2>
            Welcome,
            <?php echo htmlspecialchars($user["fullname"]); ?> 👋
        </h2>

        <p>
            Email:
            <strong>
                <?php echo htmlspecialchars($user["email"]); ?>
            </strong>
        </p>

        <span class="admin">
            ADMINISTRATOR
        </span>

    </div>


    <div class="grid">


        <!-- BOOKINGS -->

        <a class="card" href="admin_bookings.php">

            <div class="icon">
                📋
            </div>

            <h3>
                Manage Bookings
            </h3>

            <p>
                View and manage customer parking bookings.
            </p>

        </a>


        <!-- PARKING -->

        <a class="card" href="manage_parking.php">

            <div class="icon">
                🅿️
            </div>

            <h3>
                Manage Parking
            </h3>

            <p>
                Add, edit and manage parking spaces.
            </p>

        </a>


        <!-- PAYMENTS -->

        <a class="card" href="payments.php">

            <div class="icon">
                💳
            </div>

            <h3>
                Payments
            </h3>

            <p>
                View customer payment records.
            </p>

        </a>


        <!-- USERS -->

        <a class="card" href="users.php">

            <div class="icon">
                👥
            </div>

            <h3>
                Users
            </h3>

            <p>
                Manage registered Smart Parking users.
            </p>

        </a>


        <!-- PARKING VIEW -->

        <a class="card" href="parking.php">

            <div class="icon">
                🔎
            </div>

            <h3>
                View Parking
            </h3>

            <p>
                View current parking space availability.
            </p>

        </a>


        <!-- HOME -->

        <a class="card" href="index.php">

            <div class="icon">
                🏠
            </div>

            <h3>
                Website Home
            </h3>

            <p>
                Return to the Smart Parking website.
            </p>

        </a>


    </div>

</div>

</body>

</html>