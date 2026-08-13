<?php

session_start();

include "db.php";


/* =========================
   CHECK ADMIN LOGIN
   ========================= */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "admin"
) {

    header("Location: login.php");
    exit();

}


$message = "";
$error = "";


/* =========================
   UPDATE BOOKING STATUS
   ========================= */

if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["update_status"])
) {

    $booking_id = intval($_POST["booking_id"]);
    $new_status = $_POST["status"];


    /* Allowed statuses */

    $allowed_statuses = [
        "Pending",
        "Confirmed",
        "Cancelled",
        "Completed"
    ];


    if (!in_array($new_status, $allowed_statuses)) {

        $error = "Invalid booking status.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE bookings
             SET status = ?
             WHERE id = ?"
        );


        if (!$stmt) {

            $error = "Database error: " . $conn->error;

        } else {

            $stmt->bind_param(
                "si",
                $new_status,
                $booking_id
            );


            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {

                    $message =
                        "Booking status updated successfully.";

                } else {

                    $error =
                        "No changes were made.";

                }

            } else {

                $error =
                    "Unable to update booking.";

            }


            $stmt->close();

        }

    }

}


/* =========================
   GET ALL BOOKINGS
   ========================= */

$sql = "

    SELECT

        bookings.id,
        bookings.vehicle_number,
        bookings.booking_date,
        bookings.start_time,
        bookings.duration,
        bookings.total_amount,
        bookings.status,
        bookings.created_at,

        users.fullname,

        parking_spaces.space_number,
        parking_spaces.location

    FROM bookings

    INNER JOIN users
        ON bookings.user_id = users.ID

    INNER JOIN parking_spaces
        ON bookings.parking_space_id =
           parking_spaces.id

    ORDER BY bookings.created_at DESC

";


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
        Manage Bookings - Smart Parking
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


        /* HEADER */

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

            padding: 10px 18px;

            border-radius: 5px;

            text-decoration: none;

            font-weight: bold;

        }


        .nav-btn:hover {

            background: #dcfce7;

        }


        /* CONTAINER */

        .container {

            width: 94%;

            max-width: 1400px;

            margin: 40px auto;

        }


        h1 {

            color: #0b3d2e;

            margin-bottom: 10px;

        }


        .subtitle {

            color: #666;

            margin-bottom: 30px;

        }


        /* MESSAGES */

        .message {

            background: #dcfce7;

            color: #166534;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 25px;

            font-weight: bold;

        }


        .error {

            background: #fee2e2;

            color: #991b1b;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 25px;

            font-weight: bold;

        }


        /* CARD */

        .card {

            background: white;

            padding: 25px;

            border-radius: 10px;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.08);

            overflow-x: auto;

        }


        /* TABLE */

        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1200px;

        }


        th {

            background: #0b3d2e;

            color: white;

            padding: 14px;

            text-align: left;

        }


        td {

            padding: 13px;

            border-bottom: 1px solid #ddd;

            vertical-align: middle;

        }


        tr:hover {

            background: #f8faf9;

        }


        /* USER */

        .user-name {

            font-weight: bold;

            color: #0b3d2e;

        }


        /* SPACE */

        .space {

            font-weight: bold;

            color: #0b3d2e;

        }


        /* AMOUNT */

        .amount {

            color: #16a34a;

            font-weight: bold;

            white-space: nowrap;

        }


        /* STATUS */

        .status {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

            white-space: nowrap;

        }


        .pending {

            background: #fef3c7;

            color: #92400e;

        }


        .confirmed {

            background: #dcfce7;

            color: #166534;

        }


        .cancelled {

            background: #fee2e2;

            color: #991b1b;

        }


        .completed {

            background: #dbeafe;

            color: #1e40af;

        }


        /* UPDATE FORM */

        .status-form {

            display: flex;

            gap: 6px;

            align-items: center;

        }


        .status-form select {

            padding: 8px;

            border: 1px solid #ccc;

            border-radius: 5px;

        }


        .update-btn {

            background: #2563eb;

            color: white;

            border: none;

            padding: 8px 12px;

            border-radius: 5px;

            cursor: pointer;

            font-weight: bold;

        }


        .update-btn:hover {

            background: #1d4ed8;

        }


        /* NO BOOKINGS */

        .no-bookings {

            text-align: center;

            padding: 50px;

        }


        .no-bookings-icon {

            font-size: 60px;

            margin-bottom: 15px;

        }


        .no-bookings h2 {

            color: #0b3d2e;

            margin-bottom: 10px;

        }


        /* MOBILE */

        @media (max-width: 700px) {

            .navbar {

                flex-direction: column;

                gap: 15px;

            }

            .container {

                width: 96%;

            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<header>

    <div class="navbar">


        <div class="logo">

            🚗 Smart Parking — ADMIN

        </div>


        <div class="nav-links">


            <a
                href="admin_dashboard.php"
                class="nav-btn"
            >
                Dashboard
            </a>


            <a
                href="manage_parking.php"
                class="nav-btn"
            >
                Parking Spaces
            </a>


        </div>

    </div>

</header>


<!-- MAIN -->

<div class="container">


    <h1>

        Manage Bookings

    </h1>


    <p class="subtitle">

        View and manage all customer parking reservations.

    </p>


    <!-- SUCCESS MESSAGE -->

    <?php if ($message != ""): ?>

        <div class="message">

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->

    <?php if ($error != ""): ?>

        <div class="error">

            <?php

            echo htmlspecialchars($error);

            ?>

        </div>

    <?php endif; ?>


    <div class="card">


        <?php if ($result->num_rows > 0): ?>


            <table>


                <thead>

                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Parking Space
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

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php while (
                    $booking =
                    $result->fetch_assoc()
                ): ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <?php

                            echo $booking["id"];

                            ?>

                        </td>


                        <!-- CUSTOMER -->

                        <td class="user-name">

                            👤

                            <?php

                            echo htmlspecialchars(
                                $booking["fullname"]
                            );

                            ?>

                        </td>


                        <!-- SPACE -->

                        <td class="space">

                            🅿️

                            <?php

                            echo htmlspecialchars(
                                $booking["space_number"]
                            );

                            ?>

                        </td>


                        <!-- LOCATION -->

                        <td>

                            📍

                            <?php

                            echo htmlspecialchars(
                                $booking["location"]
                            );

                            ?>

                        </td>


                        <!-- VEHICLE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $booking["vehicle_number"]
                            );

                            ?>

                        </td>


                        <!-- DATE -->

                        <td>

                            <?php

                            echo date(
                                "d M Y",
                                strtotime(
                                    $booking["booking_date"]
                                )
                            );

                            ?>

                        </td>


                        <!-- TIME -->

                        <td>

                            <?php

                            echo date(
                                "h:i A",
                                strtotime(
                                    $booking["start_time"]
                                )
                            );

                            ?>

                        </td>


                        <!-- DURATION -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $booking["duration"]
                            );

                            ?>

                            hour(s)

                        </td>


                        <!-- AMOUNT -->

                        <td class="amount">

                            KSh

                            <?php

                            echo number_format(
                                $booking["total_amount"],
                                2
                            );

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>


                            <?php

                            $status =
                                strtolower(
                                    trim(
                                        $booking["status"]
                                    )
                                );

                            ?>


                            <span
                                class="status
                                <?php
                                echo htmlspecialchars(
                                    $status
                                );
                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $booking["status"]
                                );

                                ?>

                            </span>


                        </td>


                        <!-- ACTION -->

                        <td>


                            <form
                                method="POST"
                                class="status-form"
                            >


                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?php

                                    echo $booking["id"];

                                    ?>"
                                >


                                <select
                                    name="status"
                                >


                                    <option
                                        value="Pending"
                                        <?php

                                        if (
                                            $booking["status"]
                                            == "Pending"
                                        ) {

                                            echo "selected";

                                        }

                                        ?>
                                    >

                                        Pending

                                    </option>


                                    <option
                                        value="Confirmed"
                                        <?php

                                        if (
                                            $booking["status"]
                                            == "Confirmed"
                                        ) {

                                            echo "selected";

                                        }

                                        ?>
                                    >

                                        Confirmed

                                    </option>


                                    <option
                                        value="Completed"
                                        <?php

                                        if (
                                            $booking["status"]
                                            == "Completed"
                                        ) {

                                            echo "selected";

                                        }

                                        ?>
                                    >

                                        Completed

                                    </option>


                                    <option
                                        value="Cancelled"
                                        <?php

                                        if (
                                            $booking["status"]
                                            == "Cancelled"
                                        ) {

                                            echo "selected";

                                        }

                                        ?>
                                    >

                                        Cancelled

                                    </option>


                                </select>


                                <button
                                    type="submit"
                                    name="update_status"
                                    class="update-btn"
                                >

                                    Update

                                </button>


                            </form>


                        </td>


                    </tr>


                <?php endwhile; ?>


                </tbody>


            </table>


        <?php else: ?>


            <div class="no-bookings">


                <div class="no-bookings-icon">

                    📋

                </div>


                <h2>

                    No Bookings Found

                </h2>


                <p>

                    There are currently no customer bookings.

                </p>


            </div>


        <?php endif; ?>


    </div>

</div>


<!-- FOOTER -->

<footer>

    <p>

        © 2026 Smart Parking System.
        All Rights Reserved.

    </p>

</footer>


</body>

</html>

<?php

// Close statement

if (isset($stmt)) {

    $stmt->close();

}

?>