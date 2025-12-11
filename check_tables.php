<?php
require_once 'config.php';

echo "Checking for users table in current database...<br>";

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "Users table exists in current database.<br>";

    // Check admin user
    $sql = "SELECT username, password FROM users WHERE username = 'admin'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "Admin user found.<br>";
        echo "Current hash: " . $user['password'] . "<br>";
        echo "Testing 'admin123': " . (password_verify('admin123', $user['password']) ? 'VALID' : 'INVALID') . "<br>";
    } else {
        echo "Admin user not found.<br>";
    }
} else {
    echo "Users table does NOT exist in current database.<br>";
}

// Check if there's a hospital_system database and if it has users
echo "<br>Checking hospital_system database...<br>";
$conn->select_db('hospital_system');
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "Users table exists in hospital_system database.<br>";

    $sql = "SELECT username, password FROM users WHERE username = 'admin'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "Admin user found in hospital_system.<br>";
        echo "Hash: " . $user['password'] . "<br>";
        echo "Testing 'admin123': " . (password_verify('admin123', $user['password']) ? 'VALID' : 'INVALID') . "<br>";
    }
} else {
    echo "Users table does NOT exist in hospital_system database.<br>";
}

$conn->close();
?>
