<?php
$page_title = 'Schedule Appointment';
include 'header.php';

$message = '';
$preselected_patient = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
$preselected_doctor = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $reason = sanitize($_POST['reason']);

    // Check if patient exists
    $patient_check = $conn->query("SELECT id FROM patients WHERE id = $patient_id");
    if ($patient_check->num_rows == 0) {
        $message = '<div class="alert alert-danger">Invalid patient selected!</div>';
    }

    // Check if doctor exists
    $doctor_check = $conn->query("SELECT id FROM doctors WHERE id = $doctor_id");
    if ($doctor_check->num_rows == 0) {
        $message = '<div class="alert alert-danger">Invalid doctor selected!</div>';
    }

    // Check for scheduling conflicts
    if (!$message) {
        $conflict_check = $conn->query("
            SELECT id FROM appointments
            WHERE doctor_id = $doctor_id
            AND appointment_date = '$appointment_date'
            AND appointment_time = '$appointment_time'
            AND status != 'cancelled'
        ");

        if ($conflict_check->num_rows > 0) {
            $message = '<div class="alert alert-warning">This time slot is already booked for the selected doctor!</div>';
        }
    }

    if (!$message) {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) VALUES ($patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$reason')";

        if ($conn->query($sql) === TRUE) {
            $message = '<div class="alert alert-success">Appointment scheduled successfully!</div>';
            // Redirect after 2 seconds
            echo '<meta http-equiv="refresh" content="2;url=appointments.php">';
        } else {
            $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
        }
    }
}

// Get patients and doctors for dropdowns
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
$doctors = $conn->query("SELECT id, full_name, specialization FROM doctors ORDER BY full_name");
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Schedule New Appointment</h5>
                <a href="appointments.php" class="btn btn-secondary btn-sm">Back to Appointments</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="patient_id" class="form-label">Patient *</label>
                                <select class="form-control" id="patient_id" name="patient_id" required>
                                    <option value="">Select Patient</option>
                                    <?php while ($patient = $patients->fetch_assoc()): ?>
                                    <option value="<?php echo $patient['id']; ?>" <?php echo $preselected_patient == $patient['id'] ? 'selected' : ''; ?>>
                                        <?php echo $patient['full_name']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="doctor_id" class="form-label">Doctor *</label>
                                <select class="form-control" id="doctor_id" name="doctor_id" required>
                                    <option value="">Select Doctor</option>
                                    <?php while ($doctor = $doctors->fetch_assoc()): ?>
                                    <option value="<?php echo $doctor['id']; ?>" <?php echo $preselected_doctor == $doctor['id'] ? 'selected' : ''; ?>>
                                        <?php echo $doctor['full_name']; ?> (<?php echo $doctor['specialization']; ?>)
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="appointment_date" class="form-label">Appointment Date *</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="appointment_time" class="form-label">Appointment Time *</label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Visit</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Describe the reason for this appointment..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Schedule Appointment</button>
                    <a href="appointments.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-select current time + 1 hour for better UX
document.addEventListener('DOMContentLoaded', function() {
    const timeInput = document.getElementById('appointment_time');
    if (!timeInput.value) {
        const now = new Date();
        now.setHours(now.getHours() + 1);
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        timeInput.value = `${hours}:${minutes}`;
    }
});
</script>

<?php include 'footer.php'; ?>
