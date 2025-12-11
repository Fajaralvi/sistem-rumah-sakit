<?php
require_once 'config.php';

// Hash for 'admin123'
$new_hash = '$2y$10$j/5zywPofuEhZUi7vQmFKe9/bVR3JWabBUI.CuaUR0WIGW9EebiYu';

$sql = "UPDATE users SET password = '$new_hash' WHERE username = 'admin'";

if ($conn->query($sql) === TRUE) {
    echo "Admin password updated successfully!";
} else {
    echo "Error updating password: " . $conn->error;
}

$conn->close();
?>
