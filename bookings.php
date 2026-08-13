<?php

session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT
            bookings.*,
            parking_spaces.space_number,
            parking_spaces.location
        FROM bookings
        INNER JOIN parking_spaces
            ON bookings.parking_space_id = parking_spaces.id
        WHERE bookings.user_id = ?
        ORDER BY bookings.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Bookings - Smart Parking</title>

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
            gap: 12px;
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

        .parking-btn {
            background: #16a34a;
            color: white;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
        }

        /* MAIN */

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 50px auto;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #666;
        }

        /* BOOKING TABLE */

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #0b3d2e;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f8faf9;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .confirmed {
            background: #dcfce7;
            color: #166534;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .completed {
            background: #dbeafe;
            color: #1e40af;
        }

        /* EMPTY */

        .empty {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty h2 {
            color: #0b3d2e;
            margin-bottom: 10px;
        }

        .empty p {
            color: #666;
            margin-bottom: 25px;
        }

        .book-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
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

        @media (max-width: 800px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                width: 95%;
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

            <a href="dashboard.php"
               class="dashboard-btn">
                Dashboard
            </a>

            <a href="parking.php"
               class="parking-btn">
                Find Parking
            </a>

            <a href="logout.php"
               class="logout-btn">
                Logout
            </a>

        </div>

    </nav>

</header>


<!-- MAIN CONTENT -->

<div class="container">

    <div class="page-title">

        <h1>
            My Bookings
        </h1>

        <p>
            View and manage your parking reservations.
        </p>

    </div>


    <div class="table-container">

        <?php if ($result->num_rows > 0): ?>

            <table>

                <thead>

                    <tr>

                        <th>
                            Booking ID
                        </th>

                        <th>
                            Space
                        </th>

                        <th>
                            Location
                        </th>

                        <th>
                            Vehicle
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Time
                        </th>

                        <th>
                            Duration
                        </th>

                        <th>
                            Amount
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php while ($booking = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                #<?php
                                echo $booking["id"];
                                ?>
                            </td>

                            <td>
                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["space_number"]
                                    );
                                    ?>
                                </strong>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $booking["location"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $booking["vehicle_number"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $booking["booking_date"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $booking["start_time"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo $booking["duration"];
                                ?> hour(s)
                            </td>

                            <td>
                                KSh
                                <?php
                                echo number_format(
                                    $booking["total_amount"],
                                    2
                                );
                                ?>
                            </td>

                            <td>

                                <?php

                                $status =
                                    strtolower(
                                        $booking["status"]
                                    );

                                ?>

                                <span
                                    class="status
                                    <?php
                                    echo $status;
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $booking["status"]
                                    );
                                    ?>

                                </span>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>


        <?php else: ?>

            <div class="empty">

                <div class="empty-icon">
                    📅
                </div>

                <h2>
                    No Bookings Yet
                </h2>

                <p>
                    You have not made any parking reservations.
                </p>

                <a
                    href="parking.php"
                    class="book-btn"
                >
                    Find Parking
                </a>

            </div>

        <?php endif; ?>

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

<?php

$stmt->close();

?>