<?php

session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM parking_spaces ORDER BY space_number";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find Parking - Smart Parking</title>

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
            gap: 15px;
        }

        .nav-links a {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
        }

        .dashboard-btn {
            background: white;
            color: #0b3d2e;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
        }

        /* PAGE */

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
        }

        .page-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title h1 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #666;
        }

        /* PARKING GRID */

        .parking-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .parking-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .parking-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .parking-card h2 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .location {
            color: #666;
            margin-bottom: 10px;
        }

        .price {
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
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

        /* BOOK BUTTON */

        .book-btn {
            display: block;
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 5px;
            font-weight: bold;
        }

        .book-btn:hover {
            background: #15803d;
        }

        .disabled-btn {
            display: block;
            background: #aaa;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: bold;
        }

        /* FOOTER */

        footer {
            background: #0b3d2e;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }

        /* MOBILE */

        @media (max-width: 900px) {

            .parking-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .parking-grid {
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

        <div class="nav-links">

            <a href="dashboard.php" class="dashboard-btn">
                Dashboard
            </a>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </nav>

</header>


<!-- PARKING SPACES -->

<div class="container">

    <div class="page-title">

        <h1>
            Available Parking Spaces
        </h1>

        <p>
            Choose a parking space that suits your needs.
        </p>

    </div>


    <div class="parking-grid">

        <?php while ($row = $result->fetch_assoc()): ?>

            <div class="parking-card">

                <div class="parking-icon">
                    🚗
                </div>

                <h2>
                    <?php echo htmlspecialchars($row["space_number"]); ?>
                </h2>

                <p class="location">
                    <?php echo htmlspecialchars($row["location"]); ?>
                </p>

                <p class="price">
                    KSh <?php echo number_format($row["price_per_hour"], 2); ?> / hour
                </p>


                <?php if ($row["status"] == "Available"): ?>

                    <div class="status available">
                        Available
                    </div>

                    <a
                        href="book.php?id=<?php echo $row["id"]; ?>"
                        class="book-btn"
                    >
                        Book Now
                    </a>


                <?php elseif ($row["status"] == "Occupied"): ?>

                    <div class="status occupied">
                        Occupied
                    </div>

                    <div class="disabled-btn">
                        Not Available
                    </div>


                <?php else: ?>

                    <div class="status reserved">
                        Reserved
                    </div>

                    <div class="disabled-btn">
                        Not Available
                    </div>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    </div>

</div>


<!-- FOOTER -->

<footer>

    <p>
        © 2026 Smart Parking System. All Rights Reserved.
    </p>

</footer>


</body>

</html>