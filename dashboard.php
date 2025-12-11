<?php
$page_title = 'Dashboard';
include 'header.php';

// Get statistics
$patient_count = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$doctor_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$appointment_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = CURDATE()")->fetch_assoc()['count'];
$pending_bills = $conn->query("SELECT COUNT(*) as count FROM billing WHERE status = 'unpaid'")->fetch_assoc()['count'];

// Get recent appointments
$recent_appointments = $conn->query("
    SELECT a.*, p.full_name as patient_name, d.full_name as doctor_name
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT 5
");
?>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users"></i> Total Patients</h5>
                <h2><?php echo $patient_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-md"></i> Total Doctors</h5>
                <h2><?php echo $doctor_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-calendar-check"></i> Today's Appointments</h5>
                <h2><?php echo $appointment_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-dollar-sign"></i> Pending Bills</h5>
                <h2><?php echo $pending_bills; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Appointments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($appointment = $recent_appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $appointment['patient_name']; ?></td>
                                <td><?php echo $appointment['doctor_name']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $appointment['status'] == 'confirmed' ? 'success' : ($appointment['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="patient_add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Patient
                    </a>
                    <a href="appointment_add.php" class="btn btn-success">
                        <i class="fas fa-calendar-plus"></i> Schedule Appointment
                    </a>
                    <a href="bill_add.php" class="btn btn-warning">
                        <i class="fas fa-file-invoice-dollar"></i> Create Bill
                    </a>
                    <?php if (getUserRole() == 'admin'): ?>
                    <a href="register.php" class="btn btn-info">
                        <i class="fas fa-user-plus"></i> Register User
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
