<?php
include 'load.php'; 
$id = isset($_GET['eid']) ? $_GET['eid'] : 0;
$deleted = $scdb->query("UPDATE employers SET active = 0 WHERE ID = '".$id."'");
header('Location: employers.php');
?>