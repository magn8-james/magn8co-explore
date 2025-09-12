<?php
include 'load.php'; 
$id = isset($_GET['pid']) ? $_GET['pid'] : 0;
$deleted = $scdb->query("UPDATE prisons SET active = 0 WHERE ID = '".$id."'");
header('Location: prisons.php');
?>