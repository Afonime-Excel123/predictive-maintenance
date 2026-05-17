<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /predictive_maintenance/index.php");
    exit();
}
include 'includes/db.php';
include 'includes/header.php';

// Count total equipment
$total_eq = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM equipment"))['total'];

// Get latest prediction per equipment then count by status
$good = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM maintenance_predictions 
    WHERE prediction_status = 'Good'
    AND id IN (SELECT MAX(id) FROM maintenance_predictions GROUP BY equipment_id)
"))['total'];

$soon = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM maintenance_predictions 
    WHERE prediction_status = 'Due Soon'
    AND id IN (SELECT MAX(id) FROM maintenance_predictions GROUP BY equipment_id)
"))['total'];

$overdue = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM maintenance_predictions 
    WHERE prediction_status = 'Overdue'
    AND id IN (SELECT MAX(id) FROM maintenance_predictions GROUP BY equipment_id)
"))['total'];
?>

<div class="container">
    <div class="card">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <p style="color:#888; margin-top:5px">Predictive Maintenance Information System</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $total_eq; ?></h3>
            <p>Total Equipment</p>
        </div>
        <div class="stat-card good">
            <h3><?php echo $good; ?></h3>
            <p>Good Condition</p>
        </div>
        <div class="stat-card soon">
            <h3><?php echo $soon; ?></h3>
            <p>Due Soon</p>
        </div>
        <div class="stat-card overdue">
            <h3><?php echo $overdue; ?></h3>
            <p>Overdue</p>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card">
        <h3 style="margin-bottom:20px">Quick Actions</h3>
        <a href="/predictive_maintenance/pages/register_employee.php" class="btn btn-primary" style="margin-right:10px">Register Employee</a>
        <a href="/predictive_maintenance/pages/add_equipment.php" class="btn btn-primary" style="margin-right:10px">Add Equipment</a>
        <a href="/predictive_maintenance/pages/predict_maintenance.php" class="btn btn-success" style="margin-right:10px">Predict Maintenance</a>
        <a href="/predictive_maintenance/pages/show_predictions.php" class="btn btn-primary">Show Predictions</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

https://github.com/Afonime-Excel123/predictive-maintenance.git