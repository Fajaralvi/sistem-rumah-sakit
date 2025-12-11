<?php
require_once 'config.php';

echo "Database Configuration:<br>";
echo "Host: " . DB_HOST . "<br>";
echo "User: " . DB_USER . "<br>";
echo "Password: " . DB_PASS . "<br>";
echo "Database: " . DB_NAME . "<br><br>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connection successful!<br><br>";

// Check current database
$result = $conn->query("SELECT DATABASE() as current_db");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Current database: " . $row['current_db'] . "<br><br>";
}

// List all databases
$result = $conn->query("SHOW DATABASES");
echo "Available databases:<br>";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['Database'] . "<br>";
}
echo "<br>";

// Check if sistem_rumah_sakit exists
$result = $conn->query("SHOW DATABASES LIKE 'sistem_rumah_sakit'");
if ($result->num_rows > 0) {
    echo "Database 'sistem_rumah_sakit' exists.<br>";
} else {
    echo "Database 'sistem_rumah_sakit' does NOT exist.<br>";
}

// Check if hospital_system exists
$result = $conn->query("SHOW DATABASES LIKE 'hospital_system'");
if ($result->num_rows > 0) {
    echo "Database 'hospital_system' exists.<br>";
} else {
    echo "Database 'hospital_system' does NOT exist.<br>";
}

$conn->close();
?>
