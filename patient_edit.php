<?php
$page_title = 'Edit Patient';
include 'header.php';

$message = '';
$patient = null;

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('patients.php');
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM patients WHERE id = $id");

if ($result->num_rows == 0) {
    redirect('patients.php');
}

$patient = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $date_of_birth = sanitize($_POST['date_of_birth']);
    $gender = sanitize($_POST['gender']);
    $address = sanitize($_POST['address']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $medical_history = sanitize($_POST['medical_history']);

    $sql = "UPDATE patients SET
            full_name = '$full_name',
            phone = '$phone',
            email = '$email',
            date_of_birth = '$date_of_birth',
            gender = '$gender',
            address = '$address',
            emergency_contact = '$emergency_contact',
            medical_history = '$medical_history'
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $message = '<div class="alert alert-success">Patient updated successfully!</div>';
        // Refresh patient data
        $result = $conn->query("SELECT * FROM patients WHERE id = $id");
        $patient = $result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Edit Patient</h5>
                <a href="patients.php" class="btn btn-secondary btn-sm">Back to Patients</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $patient['full_name']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $patient['phone']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $patient['email']; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_of_birth" class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?php echo $patient['date_of_birth']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender *</label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="male" <?php echo $patient['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo $patient['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="other" <?php echo $patient['gender'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="emergency_contact" class="form-label">Emergency Contact</label>
                                <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" value="<?php echo $patient['emergency_contact']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address *</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required><?php echo $patient['address']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="medical_history" class="form-label">Medical History</label>
                        <textarea class="form-control" id="medical_history" name="medical_history" rows="4"><?php echo $patient['medical_history']; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Patient</button>
                    <a href="patients.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
