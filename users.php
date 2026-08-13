<?php

session_start();
include "db.php";

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION["email"];

$stmt = $conn->prepare("
    SELECT id, fullname, email, phone, role
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$admin = $result->fetch_assoc();
$stmt->close();

if (strtolower(trim($admin["role"])) !== "admin") {
    die("Access denied. Administrator access required.");
}


/* Get all users */

$users = $conn->query("
    SELECT id, fullname, email, phone, role
    FROM users
    ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Parking - Users</title>

<style>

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
}

.container {
    width: 94%;
    max-width: 1200px;
    margin: 35px auto;
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.back {
    background: #0b3d2e;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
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
}

tr:hover {
    background: #f5f5f5;
}

.admin {
    background: #dcfce7;
    color: #166534;
    padding: 6px 10px;
    border-radius: 15px;
    font-weight: bold;
}

.user {
    background: #e0f2fe;
    color: #075985;
    padding: 6px 10px;
    border-radius: 15px;
}

.logout {
    background: #dc2626;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
}

</style>

</head>

<body>

<header>

<h1>👥 Smart Parking Users</h1>

<a class="logout" href="logout.php">
Logout
</a>

</header>

<div class="container">

<div class="top">

<h2>Registered Users</h2>

<a class="back" href="admin_dashboard.php">
← Admin Dashboard
</a>

</div>

<div class="card">

<table>

<thead>

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Email</th>

<th>Phone</th>

<th>Role</th>

</tr>

</thead>

<tbody>

<?php if ($users && $users->num_rows > 0): ?>

<?php while ($row = $users->fetch_assoc()): ?>

<tr>

<td>
<?php echo htmlspecialchars($row["id"]); ?>
</td>

<td>
<?php echo htmlspecialchars($row["fullname"]); ?>
</td>

<td>
<?php echo htmlspecialchars($row["email"]); ?>
</td>

<td>
<?php echo htmlspecialchars($row["phone"] ?? ""); ?>
</td>

<td>

<?php if (strtolower($row["role"]) === "admin"): ?>

<span class="admin">ADMIN</span>

<?php else: ?>

<span class="user">USER</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="5">
No users found.
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>

</html>