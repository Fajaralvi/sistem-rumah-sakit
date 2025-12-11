<?php
require_once 'config.php';

$sql = "SELECT username, password FROM users WHERE username = 'admin'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "Current admin password hash: " . $user['password'] . "<br>";
    echo "Testing password 'admin123': " . (password_verify('admin123', $user['password']) ? 'VALID' : 'INVALID') . "<br>";
} else {
    echo "Admin user not found in database.";
}

$conn->close();
?>
