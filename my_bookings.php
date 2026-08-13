<?php

session_start();
include "db.php";

/* Make sure user is logged in */
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION["email"];

/* Get logged-in user */
$user_stmt = $conn->prepare("
    SELECT id, fullname, email
    FROM users
    WHERE email = ?
    LIMIT 1
");

$user_stmt->bind_param("s", $email);
$user_stmt->execute();

$user_result = $user_stmt->get_result();

if ($user_result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $user_result->fetch_assoc();
$user_id = (int)$user["id"];

$user_stmt->close();


/* Get bookings */
$stmt = $conn->prepare("
    SELECT *
    FROM bookings
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$bookings = $stmt->get_result();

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
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f5;
}

header {
    background: #0b3d2e;
    color: white;
    padding: 18px 30px;

    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    margin: 0;
    font-size: 23px;
}

.logout {
    background: #dc2626;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
}

.container {
    width: 94%;
    max-width: 1200px;
    margin: 35px auto;
}

.back {
    display: inline-block;
    background: #0b3d2e;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
    overflow-x: auto;
}

h2 {
    color: #0b3d2e;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #0b3d2e;
    color: white;
    padding: 13px;
    text-align: left;
}

td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f8faf9;
}

.pay {
    display: inline-block;
    background: #16a34a;
    color: white;
    text-decoration: none;
    padding: 9px 14px;
    border-radius: 6px;
    font-weight: bold;
}

.pay:hover {
    background: #15803d;
}

.paid {
    color: #166534;
    font-weight: bold;
}

.pending {
    color: #92400e;
    font-weight: bold;
}

.cancelled {
    color: #b91c1c;
    font-weight: bold;
}

</style>

</head>

<body>

<header>

<h1>🚗 Smart Parking - My Bookings</h1>

<a class="logout" href="logout.php">
Logout
</a>

</header>


<div class="container">

<a class="back" href="dashboard.php">
← Dashboard
</a>


<div class="card">

<h2>My Bookings</h2>


<?php if ($bookings->num_rows > 0): ?>

<table>

<thead>

<tr>

<th>Booking ID</th>
<th>Parking Space</th>
<th>Date</th>
<th>Time</th>
<th>Amount</th>
<th>Status</th>
<th>Payment</th>

</tr>

</thead>

<tbody>


<?php while ($booking = $bookings->fetch_assoc()): ?>

<?php

$booking_id = (int)$booking["id"];

$status = strtolower(
    trim($booking["status"] ?? "pending")
);

$amount = 0;

if (isset($booking["amount"])) {
    $amount = (float)$booking["amount"];
}

$space = $booking["parking_space"]
    ?? $booking["space_number"]
    ?? $booking["parking_id"]
    ?? "N/A";

$date = $booking["booking_date"]
    ?? $booking["date"]
    ?? "N/A";

$time = $booking["booking_time"]
    ?? $booking["time"]
    ?? "N/A";

?>

<tr>

<td>
#<?php echo $booking_id; ?>
</td>

<td>
<?php echo htmlspecialchars($space); ?>
</td>

<td>
<?php echo htmlspecialchars($date); ?>
</td>

<td>
<?php echo htmlspecialchars($time); ?>
</td>

<td>
KES <?php echo number_format($amount, 2); ?>
</td>

<td>

<span class="<?php echo htmlspecialchars($status); ?>">

<?php echo ucfirst($status); ?>

</span>

</td>

<td>

<?php if ($status !== "cancelled"): ?>

<a
    class="pay"
    href="payment.php?booking_id=<?php echo $booking_id; ?>"
>
    💳 Pay Now
</a>

<?php else: ?>

<span class="cancelled">
Cancelled
</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>


<?php else: ?>

<p>
You do not have any bookings yet.
</p>

<a class="pay" href="find_parking.php">
Find Parking
</a>

<?php endif; ?>


</div>

</div>

</body>

</html>

<?php

$stmt->close();

$conn->close();

?>