<?php
$page_title = 'Medical Records';
include 'header.php';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM medical_records WHERE id = $id");
    redirect('records.php');
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filters
$patient_filter = isset($_GET['patient']) ? (int)$_GET['patient'] : 0;
$date_filter = isset($_GET['date']) ? sanitize($_GET['date']) : '';

// Build WHERE clause
$where_conditions = [];
if ($patient_filter) $where_conditions[] = "mr.patient_id = $patient_filter";
if ($date_filter) $where_conditions[] = "DATE(mr.created_at) = '$date_filter'";

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total records for pagination
$total_result = $conn->query("SELECT COUNT(*) as count FROM medical_records mr $where_clause");
$total_records = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_records / $per_page);

// Get medical records with patient names
$sql = "SELECT mr.*, p.full_name as patient_name
        FROM medical_records mr
        JOIN patients p ON mr.patient_id = p.id
        $where_clause
        ORDER BY mr.created_at DESC
        LIMIT $offset, $per_page";
$result = $conn->query($sql);

// Get patients for filter
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Medical Records</h2>
    <div>
        <a href="record_add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Medical Record
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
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
                <input type="date" class="form-control" name="date" value="<?php echo $date_filter; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2">Filter</button>
                <a href="records.php" class="btn btn-outline-secondary">Clear</a>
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
                        <th>Diagnosis</th>
                        <th>Treatment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($record = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $record['id']; ?></td>
                        <td><?php echo $record['patient_name']; ?></td>
                        <td><?php echo substr($record['diagnosis'], 0, 50) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo substr($record['treatment'], 0, 50) . (strlen($record['treatment']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($record['created_at'])); ?></td>
                        <td>
                            <a href="record_view.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="records.php?delete=<?php echo $record['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this medical record?')">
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
        <nav aria-label="Medical records pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&patient=<?php echo $patient_filter; ?>&date=<?php echo urlencode($date_filter); ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&patient=<?php echo $patient_filter; ?>&date=<?php echo urlencode($date_filter); ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&patient=<?php echo $patient_filter; ?>&date=<?php echo urlencode($date_filter); ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
