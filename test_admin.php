<?php

session_start();

include "db.php";

echo "<h2>Smart Parking Admin Test</h2>";

echo "<hr>";

echo "<h3>Session information</h3>";

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<hr>";

echo "<h3>Admin database information</h3>";

$email = "admin@smartparking.com";

$stmt = $conn->prepare("
    SELECT id, fullname, email, role
    FROM users
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    echo "<p style='color:red;'>ADMIN ACCOUNT NOT FOUND</p>";

} else {

    $user = $result->fetch_assoc();

    echo "<pre>";
    print_r($user);
    echo "</pre>";

}

$stmt->close();

echo "<hr>";

echo "<h3>Database connection</h3>";

if ($conn->ping()) {

    echo "<p style='color:green;'>Database connection OK</p>";

} else {

    echo "<p style='color:red;'>Database connection FAILED</p>";

}

?>