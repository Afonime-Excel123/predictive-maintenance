<?php
session_start();
session_destroy();
header("Location: /predictive_maintenance/index.php");
exit();
?>