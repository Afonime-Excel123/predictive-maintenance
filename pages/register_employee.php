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
    $employee_id      = mysqli_real_escape_string($conn, $_POST['employee_id']);
    $first_name       = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name      = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name        = mysqli_real_escape_string($conn, $_POST['last_name']);
    $employment_type  = mysqli_real_escape_string($conn, $_POST['employment_type']);
    $contact_number   = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $position         = mysqli_real_escape_string($conn, $_POST['position']);
    $username         = mysqli_real_escape_string($conn, $_POST['username']);
    $password         = md5($_POST['password']);

    // Check if employee_id or username already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE employee_id='$employee_id' OR username='$username'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = "Employee ID or username already exists.";
    } else {
        $query = "INSERT INTO users 
            (employee_id, first_name, middle_name, last_name, employment_type, contact_number, position, username, password, role)
            VALUES 
            ('$employee_id','$first_name','$middle_name','$last_name','$employment_type','$contact_number','$position','$username','$password','employee')";

        if (mysqli_query($conn, $query)) {
            $success = "Employee registered successfully!";
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom:20px">Register Employee</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Employee ID Number</label>
                <input type="text" name="employee_id" required placeholder="e.g. EMP001">
            </div>
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name">
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Employment Type</label>
                <select name="employment_type">
                    <option value="Regular">Regular</option>
                    <option value="Part-time">Part-time</option>
                </select>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number">
            </div>
            <div class="form-group">
                <label>Position</label>
                <input type="text" name="position" placeholder="e.g. Maintenance Officer">
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-success">Save Employee</button>
            <a href="/predictive_maintenance/dashboard.php" class="btn btn-primary" style="margin-left:10px">Back</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>