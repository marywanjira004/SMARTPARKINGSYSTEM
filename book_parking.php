<?php

session_start();
include "db.php";

// ==========================================
// CHECK LOGIN
// ==========================================

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION["user_id"]);
$message = "";


// ==========================================
// GET AVAILABLE PARKING SPACES
// ==========================================

$spaces = $conn->query("
    SELECT
        id,
        space_number,
        location,
        status,
        price_per_hour
    FROM parking_spaces
    WHERE status = 'Available'
    ORDER BY space_number ASC
");


// ==========================================
// PROCESS BOOKING
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $parking_space_id = intval(
        $_POST["parking_space_id"] ?? 0
    );

    $vehicle_number = trim(
        $_POST["vehicle_number"] ?? ""
    );

    $booking_date = $_POST["booking_date"] ?? "";

    $start_time = $_POST["start_time"] ?? "";

    $duration = intval(
        $_POST["duration"] ?? 0
    );


    // --------------------------------------
    // VALIDATE
    // --------------------------------------

    if (
        $parking_space_id <= 0 ||
        $vehicle_number === "" ||
        $booking_date === "" ||
        $start_time === "" ||
        $duration <= 0
    ) {

        $message = "Please fill in all fields.";

    } else {

        // --------------------------------------
        // GET PARKING SPACE
        // --------------------------------------

        $stmt = $conn->prepare("
            SELECT
                id,
                space_number,
                status,
                price_per_hour
            FROM parking_spaces
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->bind_param(
            "i",
            $parking_space_id
        );

        $stmt->execute();

        $space_result = $stmt->get_result();

        if ($space_result->num_rows === 0) {

            $message = "Parking space not found.";

        } else {

            $space = $space_result->fetch_assoc();


            // --------------------------------------
            // CHECK AVAILABILITY
            // --------------------------------------

            if ($space["status"] !== "Available") {

                $message =
                    "Sorry, this parking space is no longer available.";

            } else {

                // --------------------------------------
                // CALCULATE TOTAL
                // --------------------------------------

                $price_per_hour =
                    floatval($space["price_per_hour"]);

                $total_amount =
                    $price_per_hour * $duration;


                // --------------------------------------
                // INSERT BOOKING
                // --------------------------------------

                $insert = $conn->prepare("
                    INSERT INTO bookings
                    (
                        user_id,
                        parking_space_id,
                        vehicle_number,
                        booking_date,
                        start_time,
                        duration,
                        total_amount,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')
                ");

                $insert->bind_param(
                    "iisssid",
                    $user_id,
                    $parking_space_id,
                    $vehicle_number,
                    $booking_date,
                    $start_time,
                    $duration,
                    $total_amount
                );


                if ($insert->execute()) {

                    // ==================================
                    // GET NEW BOOKING ID
                    // ==================================

                    $booking_id =
                        $conn->insert_id;


                    // ==================================
                    // SAVE BOOKING ID IN SESSION
                    // ==================================

                    $_SESSION["last_booking_id"] =
                        $booking_id;


                    // ==================================
                    // MARK SPACE AS RESERVED
                    // ==================================

                    $update = $conn->prepare("
                        UPDATE parking_spaces
                        SET status = 'Reserved'
                        WHERE id = ?
                    ");

                    $update->bind_param(
                        "i",
                        $parking_space_id
                    );

                    $update->execute();

                    $update->close();


                    $insert->close();
                    $stmt->close();


                    // ==================================
                    // GO TO BOOKING SUCCESS
                    // ==================================

                    header(
                        "Location: booking_success.php?booking_id="
                        . urlencode($booking_id)
                    );

                    exit();


                } else {

                    $message =
                        "Unable to create booking: "
                        . $conn->error;

                }

                $insert->close();
            }
        }

        $stmt->close();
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

<title>
    Book Parking - Smart Parking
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


header {

    background: #0b3d2e;

    padding: 18px 6%;

}


.navbar {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

}


.logo {

    color: white;

    font-size: 23px;

    font-weight: bold;

}


.nav-links {

    display: flex;

    gap: 8px;

    flex-wrap: wrap;

}


.nav-links a {

    color: white;

    text-decoration: none;

    padding: 9px 12px;

    border-radius: 5px;

}


.nav-links a:hover {

    background: #145c45;

}


.container {

    width: 92%;

    max-width: 800px;

    margin: 40px auto;

}


.card {

    background: white;

    padding: 30px;

    border-radius: 12px;

    box-shadow:
        0 5px 25px
        rgba(0,0,0,0.08);

}


h1 {

    color: #0b3d2e;

    margin-bottom: 10px;

}


.subtitle {

    color: #666;

    margin-bottom: 25px;

}


.message {

    background: #fee2e2;

    color: #991b1b;

    padding: 13px;

    border-radius: 6px;

    margin-bottom: 20px;

}


.form-group {

    margin-bottom: 20px;

}


label {

    display: block;

    font-weight: bold;

    margin-bottom: 7px;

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


button {

    width: 100%;

    padding: 14px;

    background: #16a34a;

    color: white;

    border: none;

    border-radius: 7px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

}


button:hover {

    background: #15803d;

}


.info {

    background: #f0fdf4;

    padding: 15px;

    border-radius: 7px;

    margin-bottom: 20px;

    color: #166534;

}

</style>

</head>


<body>


<header>

<div class="navbar">

<div class="logo">

🚗 Smart Parking

</div>


<div class="nav-links">

<a href="dashboard.php">
Dashboard
</a>

<a href="my_bookings.php">
My Bookings
</a>

<a href="logout.php">
Logout
</a>

</div>

</div>

</header>


<div class="container">


<div class="card">


<h1>
    🅿️ Book Parking Space
</h1>


<p class="subtitle">

Choose an available parking space and make your reservation.

</p>


<?php if ($message !== ""): ?>

<div class="message">

<?php

echo htmlspecialchars($message);

?>

</div>

<?php endif; ?>


<div class="info">

💡 After completing your booking,
you will be taken to the payment page.

</div>


<form
    method="POST"
    action="book_parking.php"
>


<!-- PARKING SPACE -->

<div class="form-group">

<label>
    Parking Space
</label>


<select
    name="parking_space_id"
    required
>

<option value="">
    -- Select Parking Space --
</option>


<?php if (
    $spaces &&
    $spaces->num_rows > 0
): ?>


<?php while (
    $space = $spaces->fetch_assoc()
): ?>


<option
    value="<?php echo $space["id"]; ?>"
>

<?php

echo htmlspecialchars(
    $space["space_number"]
);

?>

 -

<?php

echo htmlspecialchars(
    $space["location"]
);

?>

 -

KSh

<?php

echo number_format(
    $space["price_per_hour"],
    2
);

?>

/hour

</option>


<?php endwhile; ?>


<?php else: ?>


<option value="">
    No parking spaces available
</option>


<?php endif; ?>


</select>

</div>



<!-- VEHICLE -->

<div class="form-group">

<label>
    Vehicle Registration Number
</label>


<input
    type="text"
    name="vehicle_number"
    placeholder="Example: KDA 123A"
    required
>

</div>



<!-- DATE -->

<div class="form-group">

<label>
    Booking Date
</label>


<input
    type="date"
    name="booking_date"
    min="<?php echo date('Y-m-d'); ?>"
    required
>

</div>



<!-- TIME -->

<div class="form-group">

<label>
    Start Time
</label>


<input
    type="time"
    name="start_time"
    required
>

</div>



<!-- DURATION -->

<div class="form-group">

<label>
    Duration (Hours)
</label>


<select
    name="duration"
    required
>

<option value="">
    -- Select Duration --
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

<option value="12">
    12 Hours
</option>

</select>

</div>



<!-- SUBMIT -->

<button
    type="submit"
>

    🚗 Confirm Booking & Continue to Payment

</button>


</form>


</div>

</div>


</body>

</html>

<?php

$conn->close();

?>