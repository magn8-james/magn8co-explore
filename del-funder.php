<?php
include 'load.php'; 
$id = isset($_GET['fid']) ? $_GET['fid'] : 0;
$deleted = $scdb->query("UPDATE funders SET active = 0 WHERE ID = '".$id."'");
header('Location: funders.php');
?>