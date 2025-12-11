<?php
$page_title = 'Doctors';
include 'header.php';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM doctors WHERE id = $id");
    redirect('doctors.php');
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where_clause = $search ? "WHERE full_name LIKE '%$search%' OR specialization LIKE '%$search%' OR department LIKE '%$search%'" : '';

// Get total doctors for pagination
$total_result = $conn->query("SELECT COUNT(*) as count FROM doctors $where_clause");
$total_doctors = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_doctors / $per_page);

// Get doctors
$sql = "SELECT * FROM doctors $where_clause ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Doctors</h2>
    <div>
        <a href="doctor_add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Doctor
        </a>
    </div>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" name="search" placeholder="Search by name, specialization, or department..." value="<?php echo $search; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2">Search</button>
                <a href="doctors.php" class="btn btn-outline-secondary">Clear</a>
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
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($doctor = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $doctor['id']; ?></td>
                        <td><?php echo $doctor['full_name']; ?></td>
                        <td><?php echo $doctor['specialization']; ?></td>
                        <td><?php echo $doctor['department']; ?></td>
                        <td><?php echo $doctor['phone']; ?></td>
                        <td><?php echo $doctor['experience_years']; ?> years</td>
                        <td>
                            <a href="doctor_view.php?id=<?php echo $doctor['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="doctor_edit.php?id=<?php echo $doctor['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="doctors.php?delete=<?php echo $doctor['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this doctor?')">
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
        <nav aria-label="Doctor pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
