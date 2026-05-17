<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /predictive_maintenance/index.php");
    exit();
}
include '../includes/db.php';

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $equipment_name           = mysqli_real_escape_string($conn, $_POST['equipment_name']);
    $equipment_code           = mysqli_real_escape_string($conn, $_POST['equipment_code']);
    $description              = mysqli_real_escape_string($conn, $_POST['description']);
    $last_maintenance_date    = mysqli_real_escape_string($conn, $_POST['last_maintenance_date']);
    $maintenance_interval_days = mysqli_real_escape_string($conn, $_POST['maintenance_interval_days']);
    $operating_hours          = mysqli_real_escape_string($conn, $_POST['operating_hours']);
    $max_operating_hours      = mysqli_real_escape_string($conn, $_POST['max_operating_hours']);
    $added_by                 = $_SESSION['user_id'];

    // Check if equipment code already exists
    $check = mysqli_query($conn, "SELECT id FROM equipment WHERE equipment_code='$equipment_code'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Equipment code already exists.";
    } else {
        $query = "INSERT INTO equipment 
            (equipment_name, equipment_code, description, last_maintenance_date, maintenance_interval_days, operating_hours, max_operating_hours, added_by)
            VALUES
            ('$equipment_name','$equipment_code','$description','$last_maintenance_date','$maintenance_interval_days','$operating_hours','$max_operating_hours','$added_by')";

        if (mysqli_query($conn, $query)) {
            $success = "Equipment added successfully!";
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom:20px">Add Equipment for Maintenance</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Equipment Name</label>
                <input type="text" name="equipment_name" required placeholder="e.g. Generator A">
            </div>
            <div class="form-group">
                <label>Equipment Code</label>
                <input type="text" name="equipment_code" required placeholder="e.g. GEN001">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Brief description of the equipment"></textarea>
            </div>
            <div class="form-group">
                <label>Last Maintenance Date</label>
                <input type="date" name="last_maintenance_date" required>
            </div>
            <div class="form-group">
                <label>Maintenance Interval (days)</label>
                <input type="number" name="maintenance_interval_days" required placeholder="e.g. 60 (means service every 60 days)">
            </div>
            <div class="form-group">
                <label>Current Operating Hours</label>
                <input type="number" step="0.1" name="operating_hours" required placeholder="e.g. 1200">
            </div>
            <div class="form-group">
                <label>Max Operating Hours Before Service</label>
                <input type="number" step="0.1" name="max_operating_hours" required placeholder="e.g. 5000">
            </div>
            <button type="submit" class="btn btn-success">Save Equipment</button>
            <a href="/predictive_maintenance/dashboard.php" class="btn btn-primary" style="margin-left:10px">Back</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>