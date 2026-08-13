
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$fullname = $_SESSION["fullname"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Smart Parking System</title>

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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .welcome {
            color: white;
        }

        .logout-btn {
            background: white;
            color: #0b3d2e;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #4ade80;
        }

        /* DASHBOARD */

        .dashboard {
            padding: 50px 7%;
        }

        .dashboard h1 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .intro {
            color: #666;
            margin-bottom: 35px;
        }

        /* CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .card-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .card-btn:hover {
            background: #15803d;
        }

        /* AVAILABILITY */

        .availability {
            margin-top: 40px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .availability h2 {
            color: #0b3d2e;
            margin-bottom: 20px;
        }

        .status-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .status {
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .occupied {
            background: #fee2e2;
            color: #991b1b;
        }

        .reserved {
            background: #fef3c7;
            color: #92400e;
        }

        /* FOOTER */

        footer {
            margin-top: 50px;
            background: #0b3d2e;
            color: white;
            text-align: center;
            padding: 25px;
        }

        /* MOBILE */

        @media (max-width: 800px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-right {
                flex-direction: column;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .status-container {
                grid-template-columns: 1fr;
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

        <div class="nav-right">

            <span class="welcome">
                Welcome, <?php echo htmlspecialchars($fullname); ?>
            </span>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </nav>

</header>


<!-- DASHBOARD -->

<main class="dashboard">

    <h1>
        Parking Dashboard
    </h1>

    <p class="intro">
        Manage your parking activities from one convenient place.
    </p>


    <!-- DASHBOARD CARDS -->

    <div class="cards">


        <!-- FIND PARKING -->

        <div class="card">

            <div class="icon">
                📍
            </div>

            <h2>
                Find Parking
            </h2>

            <p>
                Search for available parking spaces and choose the one
                that is convenient for you.
            </p>

            <a href="parking.php" class="card-btn">
                Find Parking
            </a>

        </div>


        <!-- BOOKINGS -->

        <div class="card">

            <div class="icon">
                📅
            </div>

            <h2>
                My Bookings
            </h2>

            <p>
                View your current and previous parking reservations.
            </p>

            <a href="bookings.php" class="card-btn">
                View Bookings
            </a>

        </div>


        <!-- PAYMENTS -->

        <div class="card">

            <div class="icon">
                💳
            </div>

            <h2>
                Payments
            </h2>

            <p>
                View your parking payments and transaction history.
            </p>

            <a href="payments.php" class="card-btn">
                View Payments
            </a>

        </div>

    </div>


    <!-- PARKING AVAILABILITY -->

    <section class="availability">

        <h2>
            Parking Status
        </h2>

        <div class="status-container">

            <div class="status available">
                🟢 Available
            </div>

            <div class="status occupied">
                🔴 Occupied
            </div>

            <div class="status reserved">
                🟡 Reserved
            </div>

        </div>

    </section>

</main>


<!-- FOOTER -->

<footer>

    <p>
        © 2026 Smart Parking System. All Rights Reserved.
    </p>

</footer>


</body>

</html>