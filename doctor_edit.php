<?php
$page_title = 'Edit Doctor';
include 'header.php';

$message = '';
$doctor = null;

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('doctors.php');
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM doctors WHERE id = $id");

if ($result->num_rows == 0) {
    redirect('doctors.php');
}

$doctor = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $specialization = sanitize($_POST['specialization']);
    $license_number = sanitize($_POST['license_number']);
    $department = sanitize($_POST['department']);
    $experience_years = (int)$_POST['experience_years'];

    $sql = "UPDATE doctors SET
            full_name = '$full_name',
            phone = '$phone',
            email = '$email',
            specialization = '$specialization',
            license_number = '$license_number',
            department = '$department',
            experience_years = $experience_years
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $message = '<div class="alert alert-success">Doctor updated successfully!</div>';
        // Refresh doctor data
        $result = $conn->query("SELECT * FROM doctors WHERE id = $id");
        $doctor = $result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Edit Doctor</h5>
                <a href="doctors.php" class="btn btn-secondary btn-sm">Back to Doctors</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $doctor['full_name']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $doctor['phone']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $doctor['email']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="specialization" class="form-label">Specialization *</label>
                                <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo $doctor['specialization']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="license_number" class="form-label">License Number *</label>
                                <input type="text" class="form-control" id="license_number" name="license_number" value="<?php echo $doctor['license_number']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department *</label>
                                <input type="text" class="form-control" id="department" name="department" value="<?php echo $doctor['department']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="experience_years" class="form-label">Years of Experience *</label>
                        <input type="number" class="form-control" id="experience_years" name="experience_years" value="<?php echo $doctor['experience_years']; ?>" min="0" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Doctor</button>
                    <a href="doctors.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
