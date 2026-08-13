<?php

session_start();

include "db.php";


/* ==========================================
   CHECK LOGIN
   ========================================== */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}


/* ==========================================
   GET PARKING SPACES
   ========================================== */

$sql = "SELECT
            id,
            space_number,
            location,
            status,
            price_per_hour
        FROM parking_spaces
        ORDER BY id ASC";

$result = $conn->query($sql);


if (!$result) {

    die(
        "Database error: " .
        $conn->error
    );

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Find Parking - Smart Parking
    </title>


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


        /* =================================
           HEADER
           ================================= */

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

            font-size: 24px;

            font-weight: bold;

        }


        .nav-links {

            display: flex;

            gap: 10px;

        }


        .nav-btn {

            background: white;

            color: #0b3d2e;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 5px;

            font-weight: bold;

        }


        .nav-btn:hover {

            background: #dcfce7;

        }


        /* =================================
           MAIN
           ================================= */

        .container {

            width: 92%;

            max-width: 1200px;

            margin: 45px auto;

        }


        .heading {

            text-align: center;

            margin-bottom: 35px;

        }


        .heading h1 {

            color: #0b3d2e;

            font-size: 38px;

            margin-bottom: 10px;

        }


        .heading p {

            color: #666;

            font-size: 17px;

        }


        /* =================================
           LEGEND
           ================================= */

        .legend {

            display: flex;

            justify-content: center;

            gap: 25px;

            margin-bottom: 30px;

            flex-wrap: wrap;

        }


        .legend-item {

            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 14px;

        }


        .dot {

            width: 14px;

            height: 14px;

            border-radius: 50%;

        }


        .green {

            background: #16a34a;

        }


        .red {

            background: #dc2626;

        }


        .orange {

            background: #f59e0b;

        }


        /* =================================
           PARKING GRID
           ================================= */

        .parking-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 25px;

        }


        .parking-card {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.08);

            transition: 0.3s;

        }


        .parking-card:hover {

            transform: translateY(-5px);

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

            margin-bottom: 15px;

        }


        .price {

            font-size: 18px;

            font-weight: bold;

            color: #16a34a;

            margin-bottom: 15px;

        }


        /* =================================
           STATUS
           ================================= */

        .status {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 18px;

        }


        .status-available {

            background: #dcfce7;

            color: #166534;

        }


        .status-occupied {

            background: #fee2e2;

            color: #991b1b;

        }


        .status-reserved {

            background: #fef3c7;

            color: #92400e;

        }


        /* =================================
           BOOK BUTTON
           ================================= */

        .book-btn {

            display: block;

            width: 100%;

            text-align: center;

            background: #16a34a;

            color: white;

            padding: 12px;

            border-radius: 6px;

            text-decoration: none;

            font-weight: bold;

        }


        .book-btn:hover {

            background: #15803d;

        }


        .disabled-btn {

            display: block;

            width: 100%;

            text-align: center;

            background: #d1d5db;

            color: #6b7280;

            padding: 12px;

            border-radius: 6px;

            font-weight: bold;

        }


        /* =================================
           NO SPACES
           ================================= */

        .no-spaces {

            background: white;

            padding: 50px;

            text-align: center;

            border-radius: 10px;

        }


        .no-spaces h2 {

            color: #0b3d2e;

            margin-bottom: 10px;

        }


        /* =================================
           FOOTER
           ================================= */

        footer {

            margin-top: 60px;

            background: #0b3d2e;

            color: white;

            text-align: center;

            padding: 25px;

        }


        /* =================================
           RESPONSIVE
           ================================= */

        @media (max-width: 900px) {

            .parking-grid {

                grid-template-columns: 1fr 1fr;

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


            .heading h1 {

                font-size: 30px;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================
     HEADER
     ========================================== -->

<header>

    <div class="navbar">


        <div class="logo">

            🚗 Smart Parking

        </div>


        <div class="nav-links">


            <a
                href="dashboard.php"
                class="nav-btn"
            >

                Dashboard

            </a>


            <a
                href="my_bookings.php"
                class="nav-btn"
            >

                My Bookings

            </a>


        </div>


    </div>

</header>


<!-- ==========================================
     MAIN
     ========================================== -->

<div class="container">


    <div class="heading">

        <h1>

            Find Parking

        </h1>


        <p>

            Choose an available parking space
            and reserve it.

        </p>

    </div>


    <!-- LEGEND -->

    <div class="legend">


        <div class="legend-item">

            <span class="dot green"></span>

            Available

        </div>


        <div class="legend-item">

            <span class="dot red"></span>

            Occupied

        </div>


        <div class="legend-item">

            <span class="dot orange"></span>

            Reserved

        </div>


    </div>


    <!-- PARKING SPACES -->

    <?php if (
        $result->num_rows > 0
    ): ?>


        <div class="parking-grid">


        <?php while (
            $space =
            $result->fetch_assoc()
        ): ?>


            <?php

            $status =
                strtolower(
                    trim(
                        $space["status"]
                    )
                );

            ?>


            <div class="parking-card">


                <div class="parking-icon">

                    🅿️

                </div>


                <h2>

                    Space

                    <?php

                    echo htmlspecialchars(
                        $space["space_number"]
                    );

                    ?>

                </h2>


                <p class="location">

                    📍

                    <?php

                    echo htmlspecialchars(
                        $space["location"]
                    );

                    ?>

                </p>


                <p class="price">

                    KSh

                    <?php

                    echo number_format(
                        $space["price_per_hour"],
                        2
                    );

                    ?>

                    / hour

                </p>


                <!-- STATUS -->

                <?php if (
                    $status == "available"
                ): ?>


                    <span
                        class="status status-available"
                    >

                        🟢 Available

                    </span>


                    <a
                        href="book_parking.php?space_id=<?php echo $space["id"]; ?>"
                        class="book-btn"
                    >

                        Book Now

                    </a>


                <?php elseif (
                    $status == "occupied"
                ): ?>


                    <span
                        class="status status-occupied"
                    >

                        🔴 Occupied

                    </span>


                    <span
                        class="disabled-btn"
                    >

                        Not Available

                    </span>


                <?php elseif (
                    $status == "reserved"
                ): ?>


                    <span
                        class="status status-reserved"
                    >

                        🟠 Reserved

                    </span>


                    <span
                        class="disabled-btn"
                    >

                        Not Available

                    </span>


                <?php else: ?>


                    <span
                        class="status status-occupied"
                    >

                        Not Available

                    </span>


                    <span
                        class="disabled-btn"
                    >

                        Not Available

                    </span>


                <?php endif; ?>


            </div>


        <?php endwhile; ?>


        </div>


    <?php else: ?>


        <div class="no-spaces">

            <h2>

                No Parking Spaces Found

            </h2>


            <p>

                The administrator has not
                added any parking spaces yet.

            </p>

        </div>


    <?php endif; ?>


</div>


<!-- ==========================================
     FOOTER
     ========================================== -->

<footer>

    <p>

        © 2026 Smart Parking System.
        All Rights Reserved.

    </p>

</footer>


</body>

</html>

<?php

$result->free();

?>