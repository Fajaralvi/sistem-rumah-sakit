<?php
require_once 'config.php';

// Read the SQL file
$sql = file_get_contents('database.sql');

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
$success = true;
$errors = [];

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if ($conn->query($statement) === FALSE) {
            $errors[] = $conn->error;
            $success = false;
        }
    }
}

// Output result
if ($success) {
    echo "<div style='color: green; font-family: Arial, sans-serif; padding: 20px;'>";
    echo "<h2>Database initialized successfully!</h2>";
    echo "<p>All tables created and sample data inserted.</p>";
    echo "<p><strong>Default login:</strong></p>";
    echo "<ul>";
    echo "<li>Username: admin</li>";
    echo "<li>Password: admin123</li>";
    echo "</ul>";
    echo "<p><a href='login.php'>Go to Login</a></p>";
    echo "</div>";
} else {
    echo "<div style='color: red; font-family: Arial, sans-serif; padding: 20px;'>";
    echo "<h2>Database initialization failed!</h2>";
    echo "<p>Errors:</p>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "</div>";
}
?>
