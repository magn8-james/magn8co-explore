<?php
include 'load.php'; 
$id = isset($_GET['jcid']) ? $_GET['jcid'] : 0;
$deleted = $scdb->query("UPDATE job_centres SET active = 0 WHERE ID = '".$id."'");
header('Location: job-centres.php');
?>