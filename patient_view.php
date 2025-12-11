<?php
$page_title = 'View Patient';
include 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('patients.php');
}

$id = $_GET['id'];
$patient_result = $conn->query("SELECT * FROM patients WHERE id = $id");

if ($patient_result->num_rows == 0) {
    redirect('patients.php');
}

$patient = $patient_result->fetch_assoc();

// Get patient's appointments
$appointments = $conn->query("
    SELECT a.*, d.full_name as doctor_name
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.patient_id = $id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT 5
");

// Get patient's medical records
$records = $conn->query("
    SELECT r.*, d.full_name as doctor_name
    FROM medical_records r
    JOIN doctors d ON r.doctor_id = d.id
    WHERE r.patient_id = $id
    ORDER BY r.record_date DESC
    LIMIT 5
");

// Get patient's bills
$bills = $conn->query("
    SELECT * FROM billing
    WHERE patient_id = $id
    ORDER BY created_at DESC
    LIMIT 5
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Patient Details</h2>
    <div>
        <a href="patient_edit.php?id=<?php echo $id; ?>" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Patient
        </a>
        <a href="patients.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Patients
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Patient Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Full Name:</strong> <?php echo $patient['full_name']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $patient['phone']; ?></p>
                        <p><strong>Email:</strong> <?php echo $patient['email'] ?: 'N/A'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date of Birth:</strong> <?php echo date('d/m/Y', strtotime($patient['date_of_birth'])); ?> (<?php echo date_diff(date_create($patient['date_of_birth']), date_create('today'))->y; ?> years old)</p>
                        <p><strong>Gender:</strong> <?php echo ucfirst($patient['gender']); ?></p>
                        <p><strong>Emergency Contact:</strong> <?php echo $patient['emergency_contact'] ?: 'N/A'; ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <p><strong>Address:</strong> <?php echo $patient['address']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical History -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Medical History</h5>
            </div>
            <div class="card-body">
                <p><?php echo $patient['medical_history'] ?: 'No medical history recorded.'; ?></p>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Recent Appointments</h5>
                <a href="appointment_add.php?patient_id=<?php echo $id; ?>" class="btn btn-sm btn-primary">Schedule Appointment</a>
            </div>
            <div class="card-body">
                <?php if ($appointments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($appointment = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time'])); ?></td>
                                <td><?php echo $appointment['doctor_name']; ?></td>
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
                <a href="record_add.php?patient_id=<?php echo $id; ?>" class="btn btn-sm btn-success">Add Record</a>
            </div>
            <div class="card-body">
                <?php if ($records->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Doctor</th>
                                <th>Diagnosis</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($record = $records->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($record['record_date'])); ?></td>
                                <td><?php echo $record['doctor_name']; ?></td>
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
        <!-- Billing Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Billing</h5>
                <a href="bill_add.php?patient_id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Add Bill</a>
            </div>
            <div class="card-body">
                <?php if ($bills->num_rows > 0): ?>
                <div class="list-group">
                    <?php while ($bill = $bills->fetch_assoc()): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1"><?php echo substr($bill['description'], 0, 30) . (strlen($bill['description']) > 30 ? '...' : ''); ?></h6>
                            <small class="text-<?php echo $bill['status'] == 'paid' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($bill['status']); ?>
                            </small>
                        </div>
                        <p class="mb-1">Rp <?php echo number_format($bill['amount'], 0, ',', '.'); ?></p>
                        <small><?php echo date('d/m/Y', strtotime($bill['created_at'])); ?></small>
                        <div class="mt-2">
                            <a href="bill_view.php?id=<?php echo $bill['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <p class="text-muted">No bills found.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="appointment_add.php?patient_id=<?php echo $id; ?>" class="btn btn-primary">
                        <i class="fas fa-calendar-plus"></i> Schedule Appointment
                    </a>
                    <a href="record_add.php?patient_id=<?php echo $id; ?>" class="btn btn-success">
                        <i class="fas fa-file-medical"></i> Add Medical Record
                    </a>
                    <a href="bill_add.php?patient_id=<?php echo $id; ?>" class="btn btn-warning">
                        <i class="fas fa-dollar-sign"></i> Create Bill
                    </a>
                    <a href="patient_edit.php?id=<?php echo $id; ?>" class="btn btn-info">
                        <i class="fas fa-edit"></i> Edit Patient
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
