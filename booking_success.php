<?php

session_start();
include "db.php";

/*
|--------------------------------------------------------------------------
| GET BOOKING ID
|--------------------------------------------------------------------------
*/

$booking_id = 0;

if (isset($_GET["booking_id"])) {
    $booking_id = intval($_GET["booking_id"]);
}

if ($booking_id <= 0 && isset($_SESSION["last_booking_id"])) {
    $booking_id = intval($_SESSION["last_booking_id"]);
}


/*
|--------------------------------------------------------------------------
| CHECK BOOKING
|--------------------------------------------------------------------------
*/

$booking = null;

if ($booking_id > 0) {

    $stmt = $conn->prepare("
        SELECT
            b.id,
            b.user_id,
            b.parking_space_id,
            b.vehicle_number,
            b.booking_date,
            b.start_time,
            b.duration,
            b.total_amount,
            b.status,
            p.space_number,
            p.location,
            p.price_per_hour
        FROM bookings b
        LEFT JOIN parking_spaces p
            ON b.parking_space_id = p.id
        WHERE b.id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $booking_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
    }

    $stmt->close();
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
    Booking Successful - Smart Parking
</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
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

}

.logo {

    color: white;

    font-size: 23px;

    font-weight: bold;

}

.nav-links {

    display: flex;

    gap: 10px;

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

    max-width: 850px;

    margin: 50px auto;

}

.success-card {

    background: white;

    padding: 35px;

    border-radius: 12px;

    box-shadow:
        0 5px 25px
        rgba(0,0,0,0.08);

    text-align: center;

}

.success-icon {

    font-size: 65px;

    margin-bottom: 15px;

}

h1 {

    color: #15803d;

    margin-bottom: 10px;

}

.message {

    color: #666;

    margin-bottom: 25px;

}

.booking-details {

    text-align: left;

    background: #f8faf9;

    padding: 25px;

    border-radius: 8px;

    margin: 25px 0;

}

.booking-details h2 {

    color: #0b3d2e;

    margin-bottom: 18px;

}

.detail {

    display: flex;

    justify-content: space-between;

    gap: 20px;

    padding: 11px 0;

    border-bottom: 1px solid #ddd;

}

.detail:last-child {

    border-bottom: none;

}

.label {

    font-weight: bold;

    color: #555;

}

.value {

    text-align: right;

    font-weight: bold;

}

.amount {

    color: #15803d;

    font-size: 20px;

}

.pay-button {

    display: inline-block;

    background: #16a34a;

    color: white;

    text-decoration: none;

    padding: 14px 30px;

    border-radius: 7px;

    font-size: 17px;

    font-weight: bold;

    margin: 8px;

}

.pay-button:hover {

    background: #15803d;

}

.bookings-button {

    display: inline-block;

    background: #2563eb;

    color: white;

    text-decoration: none;

    padding: 14px 25px;

    border-radius: 7px;

    font-weight: bold;

    margin: 8px;

}

.home-button {

    display: inline-block;

    background: #6b7280;

    color: white;

    text-decoration: none;

    padding: 14px 25px;

    border-radius: 7px;

    font-weight: bold;

    margin: 8px;

}

.error-card {

    background: white;

    padding: 35px;

    border-radius: 12px;

    text-align: center;

    box-shadow:
        0 5px 25px
        rgba(0,0,0,0.08);

}

.error-card h1 {

    color: #dc2626;

}

.error-card p {

    margin: 20px 0;

    color: #666;

}

@media (max-width: 650px) {

    .navbar {

        flex-direction: column;

        gap: 15px;

    }

    .nav-links {

        flex-wrap: wrap;

        justify-content: center;

    }

    .detail {

        flex-direction: column;

        gap: 5px;

    }

    .value {

        text-align: left;

    }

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

<a href="index.php">
Home
</a>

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


<?php if ($booking): ?>


<div class="success-card">

<div class="success-icon">
✅
</div>

<h1>
Booking Successful!
</h1>

<p class="message">

Your parking space has been booked successfully.

</p>


<div class="booking-details">

<h2>
Booking Details
</h2>


<div class="detail">

<span class="label">
Booking ID
</span>

<span class="value">

#
<?php echo htmlspecialchars($booking["id"]); ?>

</span>

</div>


<div class="detail">

<span class="label">
Parking Space
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["space_number"] ?? "N/A"
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Location
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["location"] ?? "N/A"
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Vehicle Number
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["vehicle_number"]
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Booking Date
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["booking_date"]
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Start Time
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["start_time"]
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Duration
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["duration"]
); ?>

 hour(s)

</span>

</div>


<div class="detail">

<span class="label">
Booking Status
</span>

<span class="value">

<?php echo htmlspecialchars(
    $booking["status"]
); ?>

</span>

</div>


<div class="detail">

<span class="label">
Total Amount
</span>

<span class="value amount">

KSh
<?php echo number_format(
    $booking["total_amount"],
    2
); ?>

</span>

</div>


</div>


<!-- ===================================
     IMPORTANT PAYMENT BUTTON
=================================== -->

<a
    href="payment.php?booking_id=<?php echo urlencode($booking_id); ?>"
    class="pay-button"
>

💳 PAY NOW

</a>


<a
    href="my_bookings.php"
    class="bookings-button"
>

📋 My Bookings

</a>


<a
    href="index.php"
    class="home-button"
>

🏠 Home

</a>


</div>


<?php else: ?>


<div class="error-card">

<div class="success-icon">
⚠️
</div>

<h1>
Booking Not Found
</h1>

<p>

We could not find the booking information.

</p>

<a
    href="book_parking.php"
    class="pay-button"
>

Book Parking

</a>

<a
    href="my_bookings.php"
    class="bookings-button"
>

My Bookings

</a>

</div>


<?php endif; ?>


</div>

</body>

</html>

<?php

$conn->close();

?>