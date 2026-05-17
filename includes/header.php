<?php if (!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Predictive Maintenance System</title>
    <link rel="stylesheet" href="/predictive_maintenance/css/style.css">
</head>
<body>
<nav class="navbar">
    <span><strong>Predictive Maintenance System</strong></span>
    <div>
        <a href="/predictive_maintenance/dashboard.php">Dashboard</a>
        <a href="/predictive_maintenance/pages/register_employee.php">Employees</a>
        <a href="/predictive_maintenance/pages/add_equipment.php">Equipment</a>
        <a href="/predictive_maintenance/pages/predict_maintenance.php">Predict</a>
        <a href="/predictive_maintenance/pages/show_predictions.php">Predictions</a>
        <a href="/predictive_maintenance/logout.php">Logout</a>
    </div>
</nav>