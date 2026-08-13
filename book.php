<?php

session_start();

include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: parking.php");
    exit();
}

$space_id = intval($_GET["id"]);

/* Get parking space */

$stmt = $conn->prepare(
    "SELECT * FROM parking_spaces WHERE id = ?"
);

$stmt->bind_param("i", $space_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Parking space not found.");
}

$space = $result->fetch_assoc();

$stmt->close();


/* Make sure space is available */

if ($space["status"] != "Available") {
    die("This parking space is no longer available.");
}


$message = "";


/* Process booking */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vehicle_number = trim($_POST["vehicle_number"]);
    $booking_date = $_POST["booking_date"];
    $start_time = $_POST["start_time"];
    $duration = intval($_POST["duration"]);


    if ($vehicle_number == "" || $booking_date == "" || $start_time == "") {

        $message = "Please fill in all required fields.";

    } elseif ($duration < 1) {

        $message = "Please select a valid duration.";

    } else {

        $total_amount =
            $duration * $space["price_per_hour"];


        /* Save booking */

        $stmt = $conn->prepare(
            "INSERT INTO bookings
            (user_id, parking_space_id, vehicle_number,
             booking_date, start_time, duration,
             total_amount, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Confirmed')"
        );

        $stmt->bind_param(
            "iisssid",
            $_SESSION["user_id"],
            $space_id,
            $vehicle_number,
            $booking_date,
            $start_time,
            $duration,
            $total_amount
        );


        if ($stmt->execute()) {

            /* Change parking space to Reserved */

            $update = $conn->prepare(
                "UPDATE parking_spaces
                 SET status = 'Reserved'
                 WHERE id = ?"
            );

            $update->bind_param("i", $space_id);

            $update->execute();

            $update->close();

            $booking_id = $stmt->insert_id;

            $stmt->close();

            header(
                "Location: booking_success.php?id=" . $booking_id
            );

            exit();

        } else {

            $message =
                "Booking failed: " . $stmt->error;

            $stmt->close();
        }
    }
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

    <title>Book Parking - Smart Parking</title>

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

        .back-btn {
            background: white;
            color: #0b3d2e;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
        }

        .booking-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #0b3d2e;
            margin-bottom: 10px;
            text-align: center;
        }

        .space-info {
            text-align: center;
            background: #f4f7f5;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
        }

        .space-info h2 {
            color: #0b3d2e;
            margin-bottom: 8px;
        }

        .space-info p {
            color: #555;
            margin: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #16a34a;
        }

        .message {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
        }

        .submit-btn {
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

        .submit-btn:hover {
            background: #15803d;
        }

        footer {
            margin-top: 50px;
            background: #0b3d2e;
            color: white;
            text-align: center;
            padding: 25px;
        }

    </style>

</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">
            🚗 Smart Parking
        </div>

        <a
            href="parking.php"
            class="back-btn"
        >
            Back to Parking
        </a>

    </nav>

</header>


<div class="container">

    <div class="booking-card">

        <h1>
            Book Parking Space
        </h1>


        <div class="space-info">

            <h2>
                🚗
                <?php
                echo htmlspecialchars(
                    $space["space_number"]
                );
                ?>
            </h2>

            <p>
                <?php
                echo htmlspecialchars(
                    $space["location"]
                );
                ?>
            </p>

            <p>
                KSh
                <?php
                echo number_format(
                    $space["price_per_hour"],
                    2
                );
                ?>
                per hour
            </p>

        </div>


        <?php if ($message != ""): ?>

            <div class="message">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action=""
        >

            <div class="form-group">

                <label>
                    Vehicle Registration Number
                </label>

                <input
                    type="text"
                    name="vehicle_number"
                    placeholder="e.g. KDA 123A"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Booking Date
                </label>

                <input
                    type="date"
                    name="booking_date"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Arrival Time
                </label>

                <input
                    type="time"
                    name="start_time"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Parking Duration
                </label>

                <select
                    name="duration"
                    required
                >

                    <option value="">
                        Select duration
                    </option>

                    <option value="1">
                        1 Hour
                    </option>

                    <option value="2">
                        2 Hours
                    </option>

                    <option value="3">
                        3 Hours
                    </option>

                    <option value="4">
                        4 Hours
                    </option>

                    <option value="5">
                        5 Hours
                    </option>

                    <option value="6">
                        6 Hours
                    </option>

                    <option value="8">
                        8 Hours
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="submit-btn"
            >
                Confirm Booking
            </button>

        </form>

    </div>

</div>


<footer>

    <p>
        © 2026 Smart Parking System. All Rights Reserved.
    </p>

</footer>

</body>

</html>