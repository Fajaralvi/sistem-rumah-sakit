<?php
require_once 'config.php';
requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('doctors.php');
}

$id = $_GET['id'];

// Check if doctor exists
$result = $conn->query("SELECT full_name FROM doctors WHERE id = $id");
if ($result->num_rows == 0) {
    redirect('doctors.php');
}

$doctor = $result->fetch_assoc();

// Check if doctor has appointments
$appointment_check = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = $id AND appointment_date >= CURDATE()");
if ($appointment_check->fetch_assoc()['count'] > 0) {
    // Redirect with error message
    header('Location: doctors.php?error=cannot_delete');
    exit();
}

// Delete doctor
if ($conn->query("DELETE FROM doctors WHERE id = $id")) {
    header('Location: doctors.php?success=deleted');
} else {
    header('Location: doctors.php?error=delete_failed');
}
exit();
?>
