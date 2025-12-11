<?php
$page_title = 'View Doctor';
include 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('doctors.php');
}

$id = $_GET['id'];
$doctor_result = $conn->query("SELECT * FROM doctors WHERE id = $id");

if ($doctor_result->num_rows == 0) {
    redirect('doctors.php');
}

$doctor = $doctor_result->fetch_assoc();

// Get doctor's appointments
$appointments = $conn->query("
    SELECT a.*, p.full_name as patient_name
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    WHERE a.doctor_id = $id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT 10
");

// Get doctor's medical records
$records = $conn->query("
    SELECT r.*, p.full_name as patient_name
    FROM medical_records r
    JOIN patients p ON r.patient_id = p.id
    WHERE r.doctor_id = $id
    ORDER BY r.record_date DESC
    LIMIT 10
");

// Get appointment statistics
$stats = $conn->query("
    SELECT
        COUNT(*) as total_appointments,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_appointments,
        SUM(CASE WHEN appointment_date = CURDATE() THEN 1 ELSE 0 END) as today_appointments
    FROM appointments
    WHERE doctor_id = $id
")->fetch_assoc();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Doctor Details</h2>
    <div>
        <a href="doctor_edit.php?id=<?php echo $id; ?>" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Doctor
        </a>
        <a href="doctors.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Doctors
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Doctor Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Professional Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Full Name:</strong> <?php echo $doctor['full_name']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $doctor['phone']; ?></p>
                        <p><strong>Email:</strong> <?php echo $doctor['email']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Specialization:</strong> <?php echo $doctor['specialization']; ?></p>
                        <p><strong>Department:</strong> <?php echo $doctor['department']; ?></p>
                        <p><strong>License Number:</strong> <?php echo $doctor['license_number']; ?></p>
                        <p><strong>Years of Experience:</strong> <?php echo $doctor['experience_years']; ?> years</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $stats['total_appointments']; ?></h5>
                        <p class="card-text">Total Appointments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $stats['completed_appointments']; ?></h5>
                        <p class="card-text">Completed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $stats['today_appointments']; ?></h5>
                        <p class="card-text">Today's Appointments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Recent Appointments</h5>
                <a href="appointment_add.php?doctor_id=<?php echo $id; ?>" class="btn btn-sm btn-primary">Schedule Appointment</a>
            </div>
            <div class="card-body">
                <?php if ($appointments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Patient</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($appointment = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time'])); ?></td>
                                <td><?php echo $appointment['patient_name']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $appointment['status'] == 'confirmed' ? 'success' : ($appointment['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="appointment_view.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No appointments found.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Medical Records -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Medical Records</h5>
                <a href="record_add.php?doctor_id=<?php echo $id; ?>" class="btn btn-sm btn-success">Add Record</a>
            </div>
            <div class="card-body">
                <?php if ($records->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Diagnosis</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($record = $records->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($record['record_date'])); ?></td>
                                <td><?php echo $record['patient_name']; ?></td>
                                <td><?php echo substr($record['diagnosis'], 0, 50) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                                <td>
                                    <a href="record_view.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No medical records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="appointment_add.php?doctor_id=<?php echo $id; ?>" class="btn btn-primary">
                        <i class="fas fa-calendar-plus"></i> Schedule Appointment
                    </a>
                    <a href="record_add.php?doctor_id=<?php echo $id; ?>" class="btn btn-success">
                        <i class="fas fa-file-medical"></i> Add Medical Record
                    </a>
                    <a href="doctor_edit.php?id=<?php echo $id; ?>" class="btn btn-info">
                        <i class="fas fa-edit"></i> Edit Doctor
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
