<?php
include('config.php');

$email = 'admin@example.com';
$new_password = 'Admin@123';

// Hash the password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update the existing admin password
$stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$stmt->bind_param("ss", $hashed_password, $email);
$stmt->execute();

echo "Admin password updated successfully!";
?>
