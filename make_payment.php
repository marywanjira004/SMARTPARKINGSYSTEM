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

$user_id = $_SESSION["user_id"];


// ==========================================
// CHECK BOOKING ID
// ==========================================

if (!isset($_POST["booking_id"])) {

    header("Location: my_bookings.php");
    exit();

}

$booking_id = intval($_POST["booking_id"]);


// ==========================================
// PAYMENT METHOD
// ==========================================

$payment_method = isset($_POST["payment_method"])
    ? trim($_POST["payment_method"])
    : "";


// ==========================================
// VALIDATE PAYMENT METHOD
// ==========================================

$allowed_methods = [
    "M-Pesa",
    "Cash",
    "Card"
];

if (!in_array($payment_method, $allowed_methods)) {

    die("Invalid payment method.");

}


// ==========================================
// GET BOOKING
// ==========================================

$stmt = $conn->prepare(

    "SELECT
        id,
        user_id,
        parking_space_id,
        total_amount,
        status

     FROM bookings

     WHERE id = ?
     AND user_id = ?

     LIMIT 1"

);


if (!$stmt) {

    die("Database error: " . $conn->error);

}


$stmt->bind_param(
    "ii",
    $booking_id,
    $user_id
);


$stmt->execute();


$result = $stmt->get_result();


if ($result->num_rows == 0) {

    $stmt->close();

    die("Booking not found.");

}


$booking = $result->fetch_assoc();


$stmt->close();


// ==========================================
// CHECK BOOKING STATUS
// ==========================================

if ($booking["status"] != "Pending") {

    die(
        "This booking cannot be paid for because its current status is "
        . htmlspecialchars($booking["status"])
        . "."
    );

}


$amount = $booking["total_amount"];

$parking_space_id =
    $booking["parking_space_id"];


// ==========================================
// CHECK IF ALREADY PAID
// ==========================================

$check_payment = $conn->prepare(

    "SELECT id

     FROM payments

     WHERE booking_id = ?

     AND payment_status = 'Paid'

     LIMIT 1"

);


$check_payment->bind_param(
    "i",
    $booking_id
);


$check_payment->execute();


$payment_result =
    $check_payment->get_result();


if ($payment_result->num_rows > 0) {

    $check_payment->close();

    die(
        "This booking has already been paid for."
    );

}


$check_payment->close();


// ==========================================
// CREATE TRANSACTION REFERENCE
// ==========================================

$transaction_reference =
    "SP" .
    date("YmdHis") .
    rand(1000, 9999);


// ==========================================
// START DATABASE TRANSACTION
// ==========================================

$conn->begin_transaction();


try {


    // ======================================
    // INSERT PAYMENT
    // ======================================

    $payment = $conn->prepare(

        "INSERT INTO payments
        (
            booking_id,
            user_id,
            amount,
            payment_method,
            transaction_reference,
            payment_status,
            payment_date
        )

        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            'Paid',
            NOW()
        )"

    );


    if (!$payment) {

        throw new Exception(
            "Unable to create payment."
        );

    }


    $payment->bind_param(

        "iidss",

        $booking_id,
        $user_id,
        $amount,
        $payment_method,
        $transaction_reference

    );


    if (!$payment->execute()) {

        $payment->close();

        throw new Exception(
            "Payment could not be recorded."
        );

    }


    $payment->close();


    // ======================================
    // UPDATE BOOKING
    // ======================================

    $update_booking = $conn->prepare(

        "UPDATE bookings

         SET status = 'Confirmed'

         WHERE id = ?

         AND user_id = ?

         AND status = 'Pending'"

    );


    if (!$update_booking) {

        throw new Exception(
            "Unable to update booking."
        );

    }


    $update_booking->bind_param(

        "ii",

        $booking_id,
        $user_id

    );


    if (!$update_booking->execute()) {

        $update_booking->close();

        throw new Exception(
            "Unable to confirm booking."
        );

    }


    if ($update_booking->affected_rows == 0) {

        $update_booking->close();

        throw new Exception(
            "Booking could not be confirmed."
        );

    }


    $update_booking->close();


    // ======================================
    // MAKE SURE SPACE IS RESERVED
    // ======================================

    $space = $conn->prepare(

        "UPDATE parking_spaces

         SET status = 'Reserved'

         WHERE id = ?"

    );


    if (!$space) {

        throw new Exception(
            "Unable to update parking space."
        );

    }


    $space->bind_param(

        "i",

        $parking_space_id

    );


    if (!$space->execute()) {

        $space->close();

        throw new Exception(
            "Unable to reserve parking space."
        );

    }


    $space->close();


    // ======================================
    // SAVE EVERYTHING
    // ======================================

    $conn->commit();


    // ======================================
    // GO TO SUCCESS PAGE
    // ======================================

    header(
        "Location: payment_success.php?booking_id="
        . $booking_id
    );

    exit();


} catch (Exception $e) {


    // ======================================
    // UNDO EVERYTHING
    // ======================================

    $conn->rollback();


    die(
        "Payment failed: "
        . htmlspecialchars($e->getMessage())
    );

}

?>