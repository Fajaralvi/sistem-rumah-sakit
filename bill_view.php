<?php
$page_title = 'Bill Details';
include 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    redirect('billing.php');
}

// Get bill details
$sql = "SELECT b.*, p.full_name as patient_name, p.phone, p.email, a.appointment_date, a.reason as appointment_reason
        FROM billing b
        LEFT JOIN patients p ON b.patient_id = p.id
        LEFT JOIN appointments a ON b.appointment_id = a.id
        WHERE b.id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    redirect('billing.php');
}

$bill = $result->fetch_assoc();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = sanitize($_POST['status']);
    $payment_date = ($new_status == 'paid') ? date('Y-m-d') : null;

    $update_sql = "UPDATE billing SET status = ?, payment_date = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssi", $new_status, $payment_date, $id);

    if ($stmt->execute()) {
        $success = "Bill status updated successfully.";
        // Refresh bill data
        $bill = $conn->query($sql)->fetch_assoc();
    } else {
        $error = "Error updating bill status.";
    }
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Bill Details #<?php echo $bill['id']; ?></h3>
                <a href="billing.php" class="btn btn-secondary btn-sm">Back to Billing</a>
            </div>
            <div class="card-body">
                <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Patient Information</h5>
                        <p><strong>Name:</strong> <?php echo $bill['patient_name']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $bill['phone']; ?></p>
                        <p><strong>Email:</strong> <?php echo $bill['email'] ?: 'N/A'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Bill Information</h5>
                        <p><strong>Description:</strong> <?php echo $bill['description']; ?></p>
                        <p><strong>Amount:</strong> $<?php echo number_format($bill['amount'], 2); ?></p>
                        <p><strong>Status:</strong>
                            <span class="badge bg-<?php echo $bill['status'] == 'paid' ? 'success' : ($bill['status'] == 'unpaid' ? 'warning' : 'danger'); ?>">
                                <?php echo ucfirst($bill['status']); ?>
                            </span>
                        </p>
                        <p><strong>Due Date:</strong> <?php echo $bill['due_date'] ? date('M d, Y', strtotime($bill['due_date'])) : 'N/A'; ?></p>
                        <p><strong>Payment Date:</strong> <?php echo $bill['payment_date'] ? date('M d, Y', strtotime($bill['payment_date'])) : 'N/A'; ?></p>
                        <p><strong>Created:</strong> <?php echo date('M d, Y H:i', strtotime($bill['created_at'])); ?></p>
                    </div>
                </div>

                <?php if ($bill['appointment_id']): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h5>Related Appointment</h5>
                        <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($bill['appointment_date'])); ?></p>
                        <p><strong>Reason:</strong> <?php echo $bill['appointment_reason'] ?: 'N/A'; ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Status Update Form -->
                <div class="row">
                    <div class="col-12">
                        <h5>Update Status</h5>
                        <form method="POST" class="d-inline">
                            <div class="input-group mb-3" style="max-width: 300px;">
                                <select class="form-select" name="status" required>
                                    <option value="unpaid" <?php echo $bill['status'] == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                    <option value="paid" <?php echo $bill['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="overdue" <?php echo $bill['status'] == 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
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
                    <a href="billing.php?delete=<?php echo $bill['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this bill?')">
                        <i class="fas fa-trash"></i> Delete Bill
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
