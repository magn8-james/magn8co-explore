<?php
include 'load.php'; 
$deleted = $scdb->query("DELETE FROM presets WHERE ID = " . $_SESSION['currentPreset'] . ";");
header('Location: reset-demo.php');
?>