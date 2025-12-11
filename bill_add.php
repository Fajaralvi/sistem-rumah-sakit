<?php
$page_title = 'Add Bill';
include 'header.php';

// Get patients for dropdown
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");

// Get appointments for dropdown (only confirmed ones)
$appointments = $conn->query("SELECT a.id, a.appointment_date, a.reason, p.full_name as patient_name
                              FROM appointments a
                              JOIN patients p ON a.patient_id = p.id
                              WHERE a.status = 'confirmed'
                              ORDER BY a.appointment_date DESC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = sanitize($_POST['patient_id']);
    $appointment_id = !empty($_POST['appointment_id']) ? sanitize($_POST['appointment_id']) : null;
    $description = sanitize($_POST['description']);
    $amount = sanitize($_POST['amount']);
    $status = sanitize($_POST['status']);
    $due_date = sanitize($_POST['due_date']);

    // Validation
    $errors = [];
    if (empty($patient_id)) $errors[] = "Patient is required.";
    if (empty($description)) $errors[] = "Description is required.";
    if (empty($amount) || !is_numeric($amount)) $errors[] = "Valid amount is required.";
    if (empty($due_date)) $errors[] = "Due date is required.";

    if (empty($errors)) {
        $sql = "INSERT INTO billing (patient_id, appointment_id, description, amount, status, due_date) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisdss", $patient_id, $appointment_id, $description, $amount, $status, $due_date);

        if ($stmt->execute()) {
            $success = "Bill added successfully.";
            // Reset form
            $_POST = [];
        } else {
            $error = "Error adding bill: " . $conn->error;
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Add New Bill</h3>
                <a href="billing.php" class="btn btn-secondary btn-sm">Back to Billing</a>
            </div>
            <div class="card-body">
                <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                        <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php while ($patient = $patients->fetch_assoc()): ?>
                                <option value="<?php echo $patient['id']; ?>" <?php echo (isset($_POST['patient_id']) && $_POST['patient_id'] == $patient['id']) ? 'selected' : ''; ?>>
                                    <?php echo $patient['full_name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="appointment_id" class="form-label">Related Appointment (Optional)</label>
                            <select class="form-select" id="appointment_id" name="appointment_id">
                                <option value="">Select Appointment</option>
                                <?php
                                $appointments->data_seek(0); // Reset pointer
                                while ($appointment = $appointments->fetch_assoc()): ?>
                                <option value="<?php echo $appointment['id']; ?>" <?php echo (isset($_POST['appointment_id']) && $_POST['appointment_id'] == $appointment['id']) ? 'selected' : ''; ?>>
                                    <?php echo date('M d, Y', strtotime($appointment['appointment_date'])) . ' - ' . $appointment['patient_name'] . ' (' . ($appointment['reason'] ?: 'No reason') . ')'; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $_POST['description'] ?? ''; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="amount" class="form-label">Amount ($) *</label>
                            <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0" value="<?php echo $_POST['amount'] ?? ''; ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="unpaid" <?php echo (isset($_POST['status']) && $_POST['status'] == 'unpaid') || !isset($_POST['status']) ? 'selected' : ''; ?>>Unpaid</option>
                                <option value="paid" <?php echo (isset($_POST['status']) && $_POST['status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="overdue" <?php echo (isset($_POST['status']) && $_POST['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" value="<?php echo $_POST['due_date'] ?? ''; ?>" required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Add Bill</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
