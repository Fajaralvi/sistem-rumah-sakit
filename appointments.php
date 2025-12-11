<?php
$page_title = 'Appointments';
include 'header.php';

// Handle status update
if (isset($_GET['update_status']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $status = sanitize($_GET['update_status']);
    $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];

    if (in_array($status, $valid_statuses)) {
        $conn->query("UPDATE appointments SET status = '$status' WHERE id = $id");
    }
    redirect('appointments.php');
}

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM appointments WHERE id = $id");
    redirect('appointments.php');
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filters
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$date_filter = isset($_GET['date']) ? sanitize($_GET['date']) : '';
$doctor_filter = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;
$patient_filter = isset($_GET['patient']) ? (int)$_GET['patient'] : 0;

// Build WHERE clause
$where_conditions = [];
if ($status_filter) $where_conditions[] = "a.status = '$status_filter'";
if ($date_filter) $where_conditions[] = "a.appointment_date = '$date_filter'";
if ($doctor_filter) $where_conditions[] = "a.doctor_id = $doctor_filter";
if ($patient_filter) $where_conditions[] = "a.patient_id = $patient_filter";

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total appointments for pagination
$total_result = $conn->query("SELECT COUNT(*) as count FROM appointments a $where_clause");
$total_appointments = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_appointments / $per_page);

// Get appointments with patient and doctor names
$sql = "SELECT a.*, p.full_name as patient_name, d.full_name as doctor_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        $where_clause
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
        LIMIT $offset, $per_page";
$result = $conn->query($sql);

// Get doctors and patients for filters
$doctors = $conn->query("SELECT id, full_name FROM doctors ORDER BY full_name");
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Appointments</h2>
    <div>
        <a href="appointment_add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Schedule Appointment
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <select class="form-control" name="status">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="date" value="<?php echo $date_filter; ?>">
            </div>
            <div class="col-md-2">
                <select class="form-control" name="doctor">
                    <option value="">All Doctors</option>
                    <?php while ($doctor = $doctors->fetch_assoc()): ?>
                    <option value="<?php echo $doctor['id']; ?>" <?php echo $doctor_filter == $doctor['id'] ? 'selected' : ''; ?>>
                        <?php echo $doctor['full_name']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control" name="patient">
                    <option value="">All Patients</option>
                    <?php while ($patient = $patients->fetch_assoc()): ?>
                    <option value="<?php echo $patient['id']; ?>" <?php echo $patient_filter == $patient['id'] ? 'selected' : ''; ?>>
                        <?php echo $patient['full_name']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2">Filter</button>
                <a href="appointments.php" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($appointment = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $appointment['id']; ?></td>
                        <td><?php echo $appointment['patient_name']; ?></td>
                        <td><?php echo $appointment['doctor_name']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time'])); ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm dropdown-toggle
                                    <?php echo $appointment['status'] == 'confirmed' ? 'btn-success' : ($appointment['status'] == 'pending' ? 'btn-warning' : ($appointment['status'] == 'completed' ? 'btn-info' : 'btn-secondary')); ?>"
                                    data-bs-toggle="dropdown">
                                    <?php echo ucfirst($appointment['status']); ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?update_status=pending&id=<?php echo $appointment['id']; ?>">Pending</a></li>
                                    <li><a class="dropdown-item" href="?update_status=confirmed&id=<?php echo $appointment['id']; ?>">Confirmed</a></li>
                                    <li><a class="dropdown-item" href="?update_status=completed&id=<?php echo $appointment['id']; ?>">Completed</a></li>
                                    <li><a class="dropdown-item" href="?update_status=cancelled&id=<?php echo $appointment['id']; ?>">Cancelled</a></li>
                                </ul>
                            </div>
                        </td>
                        <td>
                            <a href="appointment_view.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="appointment_edit.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="appointments.php?delete=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this appointment?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Appointment pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&status=<?php echo urlencode($status_filter); ?>&date=<?php echo urlencode($date_filter); ?>&doctor=<?php echo $doctor_filter; ?>&patient=<?php echo $patient_filter; ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo urlencode($status_filter); ?>&date=<?php echo urlencode($date_filter); ?>&doctor=<?php echo $doctor_filter; ?>&patient=<?php echo $patient_filter; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&status=<?php echo urlencode($status_filter); ?>&date=<?php echo urlencode($date_filter); ?>&doctor=<?php echo $doctor_filter; ?>&patient=<?php echo $patient_filter; ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
