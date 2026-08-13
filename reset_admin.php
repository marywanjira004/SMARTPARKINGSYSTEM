<?php

include "db.php";

// ADMIN DETAILS
$fullname = "System Administrator";
$email = "admin@smartparking.com";
$phone = "0700000000";
$password = "Admin123";
$role = "admin";

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check whether admin already exists
$check = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ?
    LIMIT 1
");

$check->bind_param("s", $email);
$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {

    // Update existing account
    $admin = $result->fetch_assoc();
    $admin_id = $admin["id"];

    $update = $conn->prepare("
        UPDATE users
        SET fullname = ?,
            phone = ?,
            password = ?,
            role = ?
        WHERE id = ?
    ");

    $update->bind_param(
        "ssssi",
        $fullname,
        $phone,
        $hashed_password,
        $role,
        $admin_id
    );

    if ($update->execute()) {

        echo "<h2>Admin account reset successfully!</h2>";

    } else {

        echo "Error updating admin: " . $conn->error;
    }

} else {

    // Create new admin
    $created_at = time();

    $insert = $conn->prepare("
        INSERT INTO users
        (fullname, email, phone, password, created_at, role)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $insert->bind_param(
        "ssssiss",
        $fullname,
        $email,
        $phone,
        $hashed_password,
        $created_at,
        $role
    );

    if ($insert->execute()) {

        echo "<h2>Admin account created successfully!</h2>";

    } else {

        echo "Error creating admin: " . $conn->error;
    }
}

echo "<hr>";

echo "<p><strong>Email:</strong> admin@smartparking.com</p>";

echo "<p><strong>Password:</strong> Admin123</p>";

echo "<p><strong>Role:</strong> admin</p>";

echo "<br>";

echo "<a href='login.php'>Go to Login</a>";

$conn->close();

?>