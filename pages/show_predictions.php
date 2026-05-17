<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /predictive_maintenance/index.php");
    exit();
}
include '../includes/db.php';
include '../includes/header.php';

// Get the latest prediction for each equipment
$query = "
    SELECT 
        e.equipment_name,
        e.equipment_code,
        e.last_maintenance_date,
        e.maintenance_interval_days,
        mp.prediction_status,
        mp.days_since_last_maintenance,
        mp.hours_used,
        mp.predicted_at
    FROM maintenance_predictions mp
    INNER JOIN equipment e ON mp.equipment_id = e.id
    WHERE mp.id IN (
        SELECT MAX(id) FROM maintenance_predictions GROUP BY equipment_id
    )
    ORDER BY 
        CASE mp.prediction_status
            WHEN 'Overdue'  THEN 1
            WHEN 'Due Soon' THEN 2
            WHEN 'Good'     THEN 3
        END
";

$results = mysqli_query($conn, $query);
?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom:5px">Maintenance Predictions</h2>
        <p style="color:#888; margin-bottom:25px">Showing latest prediction for each equipment. Overdue items appear first.</p>

        <table>
            <thead>
                <tr>
                    <th>Equipment</th>
                    <th>Code</th>
                    <th>Last Serviced</th>
                    <th>Days Since Service</th>
                    <th>Operating Hours</th>
                    <th>Status</th>
                    <th>Predicted At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($results)): ?>
                <tr>
                    <td><?php echo $row['equipment_name']; ?></td>
                    <td><?php echo $row['equipment_code']; ?></td>
                    <td><?php echo $row['last_maintenance_date']; ?></td>
                    <td><?php echo $row['days_since_last_maintenance']; ?> days</td>
                    <td><?php echo $row['hours_used']; ?> hrs</td>
                    <td>
                        <?php
                        $status = $row['prediction_status'];
                        $badge  = '';
                        if ($status == 'Good')     $badge = 'badge-good';
                        if ($status == 'Due Soon') $badge = 'badge-soon';
                        if ($status == 'Overdue')  $badge = 'badge-overdue';
                        ?>
                        <span class="badge <?php echo $badge; ?>"><?php echo $status; ?></span>
                    </td>
                    <td><?php echo $row['predicted_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>