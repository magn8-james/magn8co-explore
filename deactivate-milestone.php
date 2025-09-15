<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$deleted = $scdb->query("UPDATE milestones SET active = 0 WHERE ID = '".$id."'");
header('Location: system-settings.php?#milestones');
?>