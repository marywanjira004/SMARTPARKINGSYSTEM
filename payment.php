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


// ==========================================
// GET BOOKING ID
// ==========================================

$booking_id = intval($_GET["booking_id"] ?? $_POST["booking_id"] ?? 0);

if ($booking_id <= 0) {
    die("Invalid booking ID.");
}


// ==========================================
// PROCESS PAYMENT
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $payment_method = trim($_POST["payment_method"] ?? "");

    if ($payment_method === "") {
        die("Please select a payment method.");
    }


    // --------------------------------------
    // GET BOOKING
    // --------------------------------------

    $stmt = $conn->prepare("
        SELECT
            b.id,
            b.user_id,
            b.total_amount,
            b.status,
            b.vehicle_number,
            b.booking_date,
            b.start_time,
            b.duration,
            p.space_number,
            p.location
        FROM bookings b
        LEFT JOIN parking_spaces p
            ON b.parking_space_id = p.id
        WHERE b.id = ?
          AND b.user_id = ?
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
        die("Booking not found.");
    }

    $booking = $result->fetch_assoc();

    $stmt->close();


    // --------------------------------------
    // CHECK IF ALREADY PAID
    // --------------------------------------

    $check = $conn->prepare("
        SELECT id
        FROM payments
        WHERE booking_id = ?
          AND payment_status = 'Paid'
        LIMIT 1
    ");

    $check->bind_param(
        "i",
        $booking_id
    );

    $check->execute();

    $paid_result = $check->get_result();

    if ($paid_result->num_rows > 0) {

        $check->close();

        header(
            "Location: payment_success.php?booking_id="
            . urlencode($booking_id)
        );

        exit();
    }

    $check->close();


    // --------------------------------------
    // CALCULATE AMOUNT
    // --------------------------------------

    $amount = floatval(
        $booking["total_amount"]
    );


    // --------------------------------------
    // CREATE TRANSACTION REFERENCE
    // --------------------------------------

    $transaction_reference =
        "SP" .
        date("YmdHis") .
        rand(100, 999);


    // --------------------------------------
    // INSERT PAYMENT
    // --------------------------------------

    $payment = $conn->prepare("
        INSERT INTO payments
        (
            booking_id,
            user_id,
            amount,
            payment_method,
            transaction_reference,
            payment_status
        )
        VALUES (?, ?, ?, ?, ?, 'Paid')
    ");

    $payment->bind_param(
        "iidss",
        $booking_id,
        $user_id,
        $amount,
        $payment_method,
        $transaction_reference
    );


    if (!$payment->execute()) {

        die(
            "Payment could not be processed: "
            . $payment->error
        );
    }

    $payment->close();


    // --------------------------------------
    // UPDATE BOOKING
    // --------------------------------------

    $update_booking = $conn->prepare("
        UPDATE bookings
        SET status = 'Confirmed'
        WHERE id = ?
          AND user_id = ?
    ");

    $update_booking->bind_param(
        "ii",
        $booking_id,
        $user_id
    );

    $update_booking->execute();

    $update_booking->close();


    // --------------------------------------
    // GO TO SUCCESS PAGE
    // --------------------------------------

    header(
        "Location: payment_success.php?booking_id="
        . urlencode($booking_id)
        . "&reference="
        . urlencode($transaction_reference)
    );

    exit();
}


// ==========================================
// GET BOOKING INFORMATION
// ==========================================

$stmt = $conn->prepare("
    SELECT
        b.id,
        b.user_id,
        b.total_amount,
        b.status,
        b.vehicle_number,
        b.booking_date,
        b.start_time,
        b.duration,
        p.space_number,
        p.location,
        p.price_per_hour
    FROM bookings b
    LEFT JOIN parking_spaces p
        ON b.parking_space_id = p.id
    WHERE b.id = ?
      AND b.user_id = ?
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
    die("Booking not found.");
}

$booking = $result->fetch_assoc();

$stmt->close();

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
    Payment - Smart Parking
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

    max-width: 650px;

    margin: 45px auto;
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

.details {

    background: #f8faf9;

    padding: 20px;

    border-radius: 8px;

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

    font-size: 22px;

    font-weight: bold;
}

label {

    display: block;

    font-weight: bold;

    margin-bottom: 8px;
}

select {

    width: 100%;

    padding: 13px;

    border: 1px solid #ccc;

    border-radius: 6px;

    font-size: 15px;

    margin-bottom: 20px;
}

input {

    width: 100%;

    padding: 13px;

    border: 1px solid #ccc;

    border-radius: 6px;

    font-size: 15px;

    margin-bottom: 20px;
}

button {

    width: 100%;

    padding: 15px;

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

.back {

    display: block;

    text-align: center;

    margin-top: 20px;

    color: #0b3d2e;

    text-decoration: none;
}

.notice {

    background: #ecfdf5;

    color: #166534;

    padding: 14px;

    border-radius: 7px;

    margin-bottom: 20px;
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


<h1>
    💳 Make Payment
</h1>

<p class="subtitle">

Complete payment for your parking reservation.

</p>


<div class="notice">

Your booking has been created successfully.
Complete the payment below to confirm it.

</div>


<div class="details">


<div class="row">

<span>
    Booking ID
</span>

<strong>

#<?php

echo htmlspecialchars(
    $booking["id"]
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
    Total Amount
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


<form
    method="POST"
    action="payment.php"
>


<input
    type="hidden"
    name="booking_id"
    value="<?php

    echo htmlspecialchars(
        $booking["id"]
    );

    ?>"
>


<label>
    Payment Method
</label>


<select
    name="payment_method"
    required
>

<option value="">
    -- Select Payment Method --
</option>

<option value="M-Pesa">
    M-Pesa
</option>

<option value="Cash">
    Cash
</option>

<option value="Card">
    Card
</option>

</select>


<label>
    Phone Number
</label>

<input
    type="text"
    name="phone"
    placeholder="0712345678"
>


<button
    type="submit"
>

💳 Pay KSh

<?php

echo number_format(
    $booking["total_amount"],
    2
);

?>

</button>


</form>


<a
    href="my_bookings.php"
    class="back"
>

← Back to My Bookings

</a>


</div>

</div>


</body>

</html>

<?php

$conn->close();

?>