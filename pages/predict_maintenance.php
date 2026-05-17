<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /predictive_maintenance/index.php");
    exit();
}
include '../includes/db.php';

$success = "";

// This is our prediction logic
function predictStatus($last_maintenance_date, $maintenance_interval_days, $operating_hours, $max_operating_hours) {
    
    // Calculate days since last maintenance
    $today = new DateTime();
    $last  = new DateTime($last_maintenance_date);
    $days_since = $today->diff($last)->days;

    // Calculate percentages
    $days_percentage  = ($days_since / $maintenance_interval_days) * 100;
    $hours_percentage = ($operating_hours / $max_operating_hours) * 100;

    // Use whichever is worse
    $worst = max($days_percentage, $hours_percentage);

    // Decision rules
    if ($worst >= 100) {
        return ['status' => 'Overdue', 'days' => $days_since, 'hours' => $operating_hours];
    } elseif ($worst >= 80) {
        return ['status' => 'Due Soon', 'days' => $days_since, 'hours' => $operating_hours];
    } else {
        return ['status' => 'Good', 'days' => $days_since, 'hours' => $operating_hours];
    }
}

// When predict button is clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get all equipment
    $equipment_list = mysqli_query($conn, "SELECT * FROM equipment");

    while ($eq = mysqli_fetch_assoc($equipment_list)) {
        $result = predictStatus(
            $eq['last_maintenance_date'],
            $eq['maintenance_interval_days'],
            $eq['operating_hours'],
            $eq['max_operating_hours']
        );

        // Save prediction to database
        $eid    = $eq['id'];
        $status = $result['status'];
        $days   = $result['days'];
        $hours  = $result['hours'];

        mysqli_query($conn, "INSERT INTO maintenance_predictions 
            (equipment_id, prediction_status, days_since_last_maintenance, hours_used)
            VALUES ('$eid', '$status', '$days', '$hours')");
    }

    header("Location: /predictive_maintenance/pages/show_predictions.php");
    exit();
}

// Load all equipment to display
$equipment_list = mysqli_query($conn, "SELECT * FROM equipment");

include '../includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom:5px">Predict Maintenance</h2>
        <p style="color:#888; margin-bottom:20px">Click the button below to run predictions on all equipment</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <button type="submit" class="btn btn-success" style="margin-bottom:30px">
                Run Prediction on All Equipment
            </button>
        </form>

        <!-- Show current equipment and their values -->
        <h3 style="margin-bottom:15px">Current Equipment Data</h3>
        <table>
            <thead>
                <tr>
                    <th>Equipment</th>
                    <th>Code</th>
                    <th>Last Serviced</th>
                    <th>Interval (days)</th>
                    <th>Operating Hours</th>
                    <th>Max Hours</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($eq = mysqli_fetch_assoc($equipment_list)): ?>
                <tr>
                    <td><?php echo $eq['equipment_name']; ?></td>
                    <td><?php echo $eq['equipment_code']; ?></td>
                    <td><?php echo $eq['last_maintenance_date']; ?></td>
                    <td><?php echo $eq['maintenance_interval_days']; ?></td>
                    <td><?php echo $eq['operating_hours']; ?></td>
                    <td><?php echo $eq['max_operating_hours']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>