<?php
$page_title = 'Add Medical Record';
include 'header.php';

$message = '';
$preselected_patient = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = (int)$_POST['patient_id'];
    $diagnosis = sanitize($_POST['diagnosis']);
    $treatment = sanitize($_POST['treatment']);
    $medications = sanitize($_POST['medications']);
    $notes = sanitize($_POST['notes']);

    // Check if patient exists
    $patient_check = $conn->query("SELECT id FROM patients WHERE id = $patient_id");
    if ($patient_check->num_rows == 0) {
        $message = '<div class="alert alert-danger">Invalid patient selected!</div>';
    } else {
        $sql = "INSERT INTO medical_records (patient_id, diagnosis, treatment, medications, notes) VALUES ($patient_id, '$diagnosis', '$treatment', '$medications', '$notes')";

        if ($conn->query($sql) === TRUE) {
            $message = '<div class="alert alert-success">Medical record added successfully!</div>';
            // Redirect after 2 seconds
            echo '<meta http-equiv="refresh" content="2;url=records.php">';
        } else {
            $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
        }
    }
}

// Get patients for dropdown
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h5>Add Medical Record</h5>
                <a href="records.php" class="btn btn-secondary btn-sm">Back to Medical Records</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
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
                    <div class="mb-3">
                        <label for="diagnosis" class="form-label">Diagnosis *</label>
                        <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required placeholder="Enter diagnosis details..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="treatment" class="form-label">Treatment *</label>
                        <textarea class="form-control" id="treatment" name="treatment" rows="3" required placeholder="Enter treatment details..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="medications" class="form-label">Medications</label>
                        <textarea class="form-control" id="medications" name="medications" rows="2" placeholder="Enter prescribed medications..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Enter any additional notes..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Medical Record</button>
                    <a href="records.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
