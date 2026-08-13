<?php

session_start();

include "db.php";

// Check admin login
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: login.php");
    exit();
}


// Get all payments
$sql = "
    SELECT
        p.id,
        p.booking_id,
        p.user_id,
        p.amount,
        p.payment_method,
        p.transaction_reference,
        p.payment_status,
        p.payment_date,

        u.fullname,
        u.email,

        ps.space_number

    FROM payments p

    LEFT JOIN users u
        ON p.user_id = u.id

    LEFT JOIN bookings b
        ON p.booking_id = b.id

    LEFT JOIN parking_spaces ps
        ON b.parking_space_id = ps.id

    ORDER BY p.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Payments - Smart Parking Admin</title>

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
    font-size: 24px;
    font-weight: bold;
}

.nav-links {
    display: flex;
    gap: 10px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    padding: 9px 14px;
    border-radius: 5px;
}

.nav-links a:hover {
    background: #145c45;
}

.container {
    width: 95%;
    max-width: 1400px;
    margin: 40px auto;
}

h1 {
    color: #0b3d2e;
    margin-bottom: 8px;
}

.subtitle {
    color: #666;
    margin-bottom: 25px;
}

.table-container {
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1100px;
}

th {
    background: #0b3d2e;
    color: white;
    padding: 14px;
    text-align: left;
}

td {
    padding: 13px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f8faf9;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.paid {
    background: #dcfce7;
    color: #166534;
}

.pending {
    background: #fef3c7;
    color: #92400e;
}

.failed {
    background: #fee2e2;
    color: #991b1b;
}

.amount {
    color: #16a34a;
    font-weight: bold;
}

.back {
    background: white;
    color: #0b3d2e !important;
}

.empty {
    background: white;
    padding: 50px;
    text-align: center;
    border-radius: 10px;
}

</style>

</head>

<body>


<header>

<div class="navbar">

    <div class="logo">
        🚗 Smart Parking Admin
    </div>

    <div class="nav-links">

        <a href="admin_dashboard.php">
            Dashboard
        </a>

        <a href="admin_bookings.php">
            Bookings
        </a>

        <a href="manage_parking.php">
            Parking
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</header>


<div class="container">

<h1>
    Payment Management
</h1>

<p class="subtitle">
    View all parking payments made by users.
</p>


<?php if ($result->num_rows === 0): ?>

<div class="empty">

    <h2>
        No payments found
    </h2>

    <p>
        No parking payments have been recorded yet.
    </p>

</div>

<?php else: ?>


<div class="table-container">

<table>

<thead>

<tr>

    <th>Payment ID</th>

    <th>Booking ID</th>

    <th>User</th>

    <th>Email</th>

    <th>Parking Space</th>

    <th>Amount</th>

    <th>Method</th>

    <th>Transaction Reference</th>

    <th>Status</th>

    <th>Date</th>

</tr>

</thead>


<tbody>


<?php while ($payment = $result->fetch_assoc()): ?>

<tr>

<td>
    #<?php echo htmlspecialchars($payment["id"]); ?>
</td>

<td>
    #<?php echo htmlspecialchars($payment["booking_id"]); ?>
</td>

<td>
    <?php echo htmlspecialchars($payment["fullname"] ?? "N/A"); ?>
</td>

<td>
    <?php echo htmlspecialchars($payment["email"] ?? "N/A"); ?>
</td>

<td>
    <?php echo htmlspecialchars($payment["space_number"] ?? "N/A"); ?>
</td>

<td class="amount">

    KSh
    <?php
    echo number_format(
        $payment["amount"],
        2
    );
    ?>

</td>

<td>
    <?php
    echo htmlspecialchars(
        $payment["payment_method"]
    );
    ?>
</td>

<td>

    <?php
    echo htmlspecialchars(
        $payment["transaction_reference"]
    );
    ?>

</td>

<td>

<?php

$status = $payment["payment_status"];

$class = "pending";

if ($status === "Paid") {
    $class = "paid";
} elseif ($status === "Failed") {
    $class = "failed";
}

?>

<span class="status <?php echo $class; ?>">

    <?php echo htmlspecialchars($status); ?>

</span>

</td>

<td>

    <?php
    echo htmlspecialchars(
        $payment["payment_date"]
    );
    ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<?php endif; ?>


</div>

</body>

</html>