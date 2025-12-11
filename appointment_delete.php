<?php
require_once 'config.php';
requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('appointments.php');
}

$id = $_GET['id'];

// Check if appointment exists
$result = $conn->query("SELECT id FROM appointments WHERE id = $id");
if ($result->num_rows == 0) {
    redirect('appointments.php');
}

// Delete appointment
if ($conn->query("DELETE FROM appointments WHERE id = $id")) {
    header('Location: appointments.php?success=deleted');
} else {
    header('Location: appointments.php?error=delete_failed');
}
exit();
?>
