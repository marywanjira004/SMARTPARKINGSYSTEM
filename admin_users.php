<?php

session_start();

include "db.php";

// Check admin login
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    header("Location: login.php");
    exit();
}


// ==========================================
// DELETE USER
// ==========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_user"])
) {

    $user_id = intval($_POST["user_id"]);

    // Prevent admin from deleting their own account
    if ($user_id == $_SESSION["user_id"]) {

        $message = "You cannot delete your own admin account.";

    } else {

        $stmt = $conn->prepare("
            DELETE FROM users
            WHERE id = ?
        ");

        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {

            $message = "User deleted successfully.";

        } else {

            $message = "Unable to delete user.";

        }

        $stmt->close();
    }
}


// ==========================================
// GET USERS
// ==========================================

$result = $conn->query("
    SELECT id, fullname, email, phone, role
    FROM users
    ORDER BY id DESC
");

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

<title>
    Manage Users - Smart Parking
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

    width: 94%;

    max-width: 1200px;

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


.message {

    background: #dcfce7;

    color: #166534;

    padding: 12px;

    border-radius: 6px;

    margin-bottom: 20px;

}


.table-container {

    background: white;

    border-radius: 10px;

    overflow-x: auto;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,0.08);

}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 800px;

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


.role {

    display: inline-block;

    padding: 6px 12px;

    border-radius: 20px;

    font-size: 13px;

    font-weight: bold;

}


.admin {

    background: #dbeafe;

    color: #1e40af;

}


.user {

    background: #dcfce7;

    color: #166534;

}


.delete-btn {

    background: #dc2626;

    color: white;

    border: none;

    padding: 8px 12px;

    border-radius: 5px;

    cursor: pointer;

    font-weight: bold;

}


.delete-btn:hover {

    background: #b91c1c;

}


.you {

    color: #666;

    font-size: 13px;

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

        <a href="payments.php">
            Payments
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</header>


<div class="container">


<h1>
    Manage Users
</h1>


<p class="subtitle">

    View and manage registered Smart Parking users.

</p>


<?php if (isset($message)): ?>

<div class="message">

    <?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>


<div class="table-container">


<table>

<thead>

<tr>

    <th>
        ID
    </th>

    <th>
        Full Name
    </th>

    <th>
        Email
    </th>

    <th>
        Phone
    </th>

    <th>
        Role
    </th>

    <th>
        Action
    </th>

</tr>

</thead>


<tbody>


<?php while ($user = $result->fetch_assoc()): ?>

<tr>


<td>

    #<?php

    echo htmlspecialchars(
        $user["id"]
    );

    ?>

</td>


<td>

    <?php

    echo htmlspecialchars(
        $user["fullname"]
    );

    ?>


<?php if (
    $user["id"] == $_SESSION["user_id"]
): ?>

    <span class="you">
        (You)
    </span>

<?php endif; ?>


</td>


<td>

    <?php

    echo htmlspecialchars(
        $user["email"]
    );

    ?>

</td>


<td>

    <?php

    echo htmlspecialchars(
        $user["phone"] ?? "N/A"
    );

    ?>

</td>


<td>

<?php if ($user["role"] === "admin"): ?>

    <span class="role admin">
        Admin
    </span>

<?php else: ?>

    <span class="role user">
        User
    </span>

<?php endif; ?>

</td>


<td>


<?php if (
    $user["id"] != $_SESSION["user_id"]
): ?>


<form
    method="POST"
    action="admin_users.php"
    onsubmit="return confirm(
        'Are you sure you want to delete this user?'
    );"
>


<input
    type="hidden"
    name="user_id"
    value="<?php echo $user["id"]; ?>"
>


<button
    type="submit"
    name="delete_user"
    class="delete-btn"
>

    Delete

</button>


</form>


<?php else: ?>

<span class="you">
    Current account
</span>

<?php endif; ?>


</td>


</tr>

<?php endwhile; ?>


</tbody>

</table>

</div>


</div>

</body>

</html>

<?php

$result->free();

$conn->close();

?>