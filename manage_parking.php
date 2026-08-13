<?php

session_start();
include "db.php";

/* =========================
   ADMIN CHECK
========================= */

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION["email"];

$stmt = $conn->prepare("
    SELECT id, fullname, email, role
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


/* =========================
   ADD PARKING SPACE
========================= */

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";


    /* ADD */

    if ($action === "add") {

        $space_number = trim($_POST["space_number"] ?? "");
        $location = trim($_POST["location"] ?? "");
        $price = floatval($_POST["price"] ?? 0);
        $status = $_POST["status"] ?? "available";

        if ($space_number === "" || $location === "") {

            $error = "Please fill in all required fields.";

        } else {

            $check = $conn->prepare("
                SELECT id
                FROM parking_spaces
                WHERE space_number = ?
                LIMIT 1
            ");

            $check->bind_param("s", $space_number);
            $check->execute();

            $check_result = $check->get_result();

            if ($check_result->num_rows > 0) {

                $error = "That parking space already exists.";

            } else {

                $insert = $conn->prepare("
                    INSERT INTO parking_spaces
                    (space_number, location, price, status)
                    VALUES (?, ?, ?, ?)
                ");

                $insert->bind_param(
                    "ssds",
                    $space_number,
                    $location,
                    $price,
                    $status
                );

                if ($insert->execute()) {

                    $message = "Parking space added successfully.";

                } else {

                    $error = "Unable to add parking space: " . $conn->error;
                }

                $insert->close();
            }

            $check->close();
        }
    }


    /* DELETE */

    if ($action === "delete") {

        $id = intval($_POST["id"] ?? 0);

        if ($id > 0) {

            $delete = $conn->prepare("
                DELETE FROM parking_spaces
                WHERE id = ?
            ");

            $delete->bind_param("i", $id);

            if ($delete->execute()) {

                $message = "Parking space deleted successfully.";

            } else {

                $error = "Unable to delete parking space.";
            }

            $delete->close();
        }
    }


    /* UPDATE STATUS */

    if ($action === "status") {

        $id = intval($_POST["id"] ?? 0);
        $status = $_POST["status"] ?? "available";

        $allowed_status = [
            "available",
            "occupied",
            "reserved"
        ];

        if (!in_array($status, $allowed_status)) {

            $error = "Invalid parking status.";

        } else {

            $update = $conn->prepare("
                UPDATE parking_spaces
                SET status = ?
                WHERE id = ?
            ");

            $update->bind_param("si", $status, $id);

            if ($update->execute()) {

                $message = "Parking status updated.";

            } else {

                $error = "Unable to update status.";
            }

            $update->close();
        }
    }
}


/* =========================
   GET PARKING SPACES
========================= */

$spaces = $conn->query("
    SELECT *
    FROM parking_spaces
    ORDER BY id DESC
");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Manage Parking - Smart Parking</title>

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
    margin: 30px auto;
}

.back {
    display: inline-block;
    margin-bottom: 20px;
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
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
}

h2 {
    color: #0b3d2e;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
}

input,
select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.add-btn {
    background: #16a34a;
    color: white;
    margin-top: 20px;
}

.delete-btn {
    background: #dc2626;
    color: white;
}

.status-btn {
    background: #2563eb;
    color: white;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.table-container {
    overflow-x: auto;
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
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.available {
    color: #166534;
    font-weight: bold;
}

.occupied {
    color: #b91c1c;
    font-weight: bold;
}

.reserved {
    color: #92400e;
    font-weight: bold;
}

.inline-form {
    display: flex;
    gap: 6px;
    align-items: center;
}

.inline-form select {
    width: auto;
}

</style>

</head>

<body>


<header>

<h1>🅿️ Smart Parking - Manage Parking</h1>

<a class="logout" href="logout.php">
Logout
</a>

</header>


<div class="container">


<a class="back" href="admin_dashboard.php">
← Admin Dashboard
</a>


<?php if ($message !== ""): ?>

<div class="success">
<?php echo htmlspecialchars($message); ?>
</div>

<?php endif; ?>


<?php if ($error !== ""): ?>

<div class="error">
<?php echo htmlspecialchars($error); ?>
</div>

<?php endif; ?>


<!-- ADD PARKING -->

<div class="card">

<h2>Add Parking Space</h2>

<form method="POST">

<input type="hidden" name="action" value="add">

<div class="form-grid">


<div>

<label>Space Number</label>

<input
type="text"
name="space_number"
placeholder="Example: A01"
required
>

</div>


<div>

<label>Location</label>

<input
type="text"
name="location"
placeholder="Example: Main Parking"
required
>

</div>


<div>

<label>Price</label>

<input
type="number"
name="price"
step="0.01"
min="0"
placeholder="Example: 50"
required
>

</div>


<div>

<label>Status</label>

<select name="status">

<option value="available">
Available
</option>

<option value="occupied">
Occupied
</option>

<option value="reserved">
Reserved
</option>

</select>

</div>


</div>


<button class="add-btn" type="submit">
+ Add Parking Space
</button>

</form>

</div>


<!-- PARKING LIST -->

<div class="card">

<h2>Parking Spaces</h2>

<div class="table-container">

<table>

<thead>

<tr>

<th>ID</th>

<th>Space</th>

<th>Location</th>

<th>Price</th>

<th>Status</th>

<th>Actions</th>

</tr>

</thead>

<tbody>


<?php if ($spaces && $spaces->num_rows > 0): ?>


<?php while ($space = $spaces->fetch_assoc()): ?>

<tr>

<td>
<?php echo htmlspecialchars($space["id"]); ?>
</td>

<td>
<strong>
<?php echo htmlspecialchars($space["space_number"]); ?>
</strong>
</td>

<td>
<?php echo htmlspecialchars($space["location"]); ?>
</td>

<td>
KES <?php echo number_format($space["price"], 2); ?>
</td>

<td>

<span class="<?php echo strtolower($space["status"]); ?>">

<?php echo ucfirst($space["status"]); ?>

</span>

</td>

<td>


<!-- CHANGE STATUS -->

<form method="POST" class="inline-form">

<input
type="hidden"
name="action"
value="status"
>

<input
type="hidden"
name="id"
value="<?php echo $space["id"]; ?>"
>

<select name="status">

<option value="available"
<?php if ($space["status"] === "available") echo "selected"; ?>>
Available
</option>

<option value="occupied"
<?php if ($space["status"] === "occupied") echo "selected"; ?>>
Occupied
</option>

<option value="reserved"
<?php if ($space["status"] === "reserved") echo "selected"; ?>>
Reserved
</option>

</select>

<button class="status-btn" type="submit">
Update
</button>

</form>


<br>


<!-- DELETE -->

<form method="POST"
onsubmit="return confirm('Delete this parking space?');">

<input
type="hidden"
name="action"
value="delete"
>

<input
type="hidden"
name="id"
value="<?php echo $space["id"]; ?>"
>

<button class="delete-btn" type="submit">
Delete
</button>

</form>


</td>

</tr>

<?php endwhile; ?>


<?php else: ?>

<tr>

<td colspan="6">

No parking spaces have been added yet.

</td>

</tr>

<?php endif; ?>


</tbody>

</table>

</div>

</div>


</div>

</body>

</html>