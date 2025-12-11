<?php
$page_title = 'Billing';
include 'header.php';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM billing WHERE id = $id");
    redirect('billing.php');
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where_clause = $search ? "WHERE p.full_name LIKE '%$search%' OR b.description LIKE '%$search%'" : '';

// Get total bills for pagination
$total_result = $conn->query("SELECT COUNT(*) as count FROM billing b LEFT JOIN patients p ON b.patient_id = p.id $where_clause");
$total_bills = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_bills / $per_page);

// Get bills
$sql = "SELECT b.*, p.full_name as patient_name FROM billing b LEFT JOIN patients p ON b.patient_id = p.id $where_clause ORDER BY b.created_at DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Billing</h2>
    <div>
        <a href="bill_add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Bill
        </a>
    </div>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-8">
                <input type="text" class="form-control" name="search" placeholder="Search by patient name or description..." value="<?php echo $search; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2">Search</button>
                <a href="billing.php" class="btn btn-outline-secondary">Clear</a>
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
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($bill = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $bill['id']; ?></td>
                        <td><?php echo $bill['patient_name']; ?></td>
                        <td><?php echo $bill['description']; ?></td>
                        <td>$<?php echo number_format($bill['amount'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $bill['status'] == 'paid' ? 'success' : ($bill['status'] == 'unpaid' ? 'warning' : 'danger'); ?>">
                                <?php echo ucfirst($bill['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $bill['due_date'] ? date('M d, Y', strtotime($bill['due_date'])) : 'N/A'; ?></td>
                        <td>
                            <a href="bill_view.php?id=<?php echo $bill['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="billing.php?delete=<?php echo $bill['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this bill?')">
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
        <nav aria-label="Billing pagination" class="mt-4">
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
