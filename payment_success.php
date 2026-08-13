<?php

session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION["user_id"]);

$booking_id = intval($_GET["booking_id"] ?? 0);
$reference = $_GET["reference"] ?? "";

if ($booking_id <= 0) {
    die("Invalid booking ID.");
}


// Get booking and payment details
$stmt = $conn->prepare("
    SELECT
        b.id AS booking_id,
        b.vehicle_number,
        b.booking_date,
        b.start_time,
        b.duration,
        b.total_amount,
        b.status,
        p.space_number,
        p.location,
        pay.payment_method,
        pay.transaction_reference,
        pay.payment_status,
        pay.payment_date
    FROM bookings b

    LEFT JOIN parking_spaces p
        ON b.parking_space_id = p.id

    LEFT JOIN payments pay
        ON b.id = pay.booking_id
        AND pay.payment_status = 'Paid'

    WHERE b.id = ?
      AND b.user_id = ?

    ORDER BY pay.id DESC

    LIMIT 1
");

$stmt->bind_param(
    "ii",
    $booking_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Booking information not found.");
}

$booking = $result->fetch_assoc();

$stmt->close();


// Use database reference if available
if (empty($reference)) {
    $reference =
        $booking["transaction_reference"] ?? "";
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
    Payment Successful - Smart Parking
</title>

<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f4f7f5;

    color: #222;
}

header {

    background: #0b3d2e;

    padding: 18px 6%;
}

.logo {

    color: white;

    font-size: 24px;

    font-weight: bold;
}

.container {

    width: 92%;

    max-width: 700px;

    margin: 45px auto;
}

.card {

    background: white;

    padding: 35px;

    border-radius: 12px;

    box-shadow:
        0 5px 25px
        rgba(0,0,0,0.08);

    text-align: center;
}

.success-icon {

    width: 75px;

    height: 75px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #dcfce7;

    color: #16a34a;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 40px;

}

h1 {

    color: #15803d;

    margin-bottom: 10px;
}

.subtitle {

    color: #666;

    margin-bottom: 30px;
}

.details {

    background: #f8faf9;

    padding: 20px;

    border-radius: 8px;

    text-align: left;

    margin-bottom: 25px;
}

.row {

    display: flex;

    justify-content: space-between;

    gap: 20px;

    padding: 12px 0;

    border-bottom: 1px solid #ddd;
}

.row:last-child {

    border-bottom: none;
}

.amount {

    color: #15803d;

    font-size: 21px;

    font-weight: bold;
}

.reference {

    background: #ecfdf5;

    color: #166534;

    padding: 15px;

    border-radius: 7px;

    margin-bottom: 25px;

    word-break: break-all;
}

.buttons {

    display: flex;

    gap: 12px;

    flex-wrap: wrap;
}

.btn {

    flex: 1;

    min-width: 180px;

    padding: 14px;

    border-radius: 7px;

    text-decoration: none;

    font-weight: bold;

}

.primary {

    background: #16a34a;

    color: white;
}

.secondary {

    background: #e5e7eb;

    color: #222;
}

.primary:hover {

    background: #15803d;
}

</style>

</head>


<body>


<header>

<div class="logo">

🚗 Smart Parking

</div>

</header>


<div class="container">

<div class="card">


<div class="success-icon">

✓

</div>


<h1>

Payment Successful!

</h1>


<p class="subtitle">

Your parking booking has been confirmed successfully.

</p>


<div class="details">


<div class="row">

<span>
Booking ID
</span>

<strong>

#<?php

echo htmlspecialchars(
    $booking["booking_id"]
);

?>

</strong>

</div>


<div class="row">

<span>
Parking Space
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["space_number"] ?? "N/A"
);

?>

</strong>

</div>


<div class="row">

<span>
Location
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["location"] ?? "N/A"
);

?>

</strong>

</div>


<div class="row">

<span>
Vehicle
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["vehicle_number"]
);

?>

</strong>

</div>


<div class="row">

<span>
Booking Date
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["booking_date"]
);

?>

</strong>

</div>


<div class="row">

<span>
Start Time
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["start_time"]
);

?>

</strong>

</div>


<div class="row">

<span>
Duration
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["duration"]
);

?>
 hours

</strong>

</div>


<div class="row">

<span>
Payment Method
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["payment_method"] ?? "N/A"
);

?>

</strong>

</div>


<div class="row">

<span>
Payment Status
</span>

<strong>

<?php

echo htmlspecialchars(
    $booking["payment_status"] ?? "Paid"
);

?>

</strong>

</div>


<div class="row">

<span>
Amount Paid
</span>

<strong class="amount">

KSh

<?php

echo number_format(
    $booking["total_amount"],
    2
);

?>

</strong>

</div>


</div>


<?php if (!empty($reference)): ?>

<div class="reference">

<strong>
Transaction Reference:
</strong>

<br><br>

<?php

echo htmlspecialchars($reference);

?>

</div>

<?php endif; ?>


<div class="buttons">


<a
    href="my_bookings.php"
    class="btn primary"
>

📋 My Bookings

</a>


<a
    href="dashboard.php"
    class="btn secondary"
>

🏠 Dashboard

</a>


</div>


</div>

</div>


</body>

</html>

<?php

$conn->close();

?>