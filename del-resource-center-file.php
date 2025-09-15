<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$fid = isset($_GET['fid']) ? $_GET['fid'] : 0;
$deleted = $scdb->query("UPDATE resource_files SET active = 0 WHERE ID = '".$id."';");
header('Location: resource-center.php?fid='.$fid);
?>