<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;
$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;

$deleted = $scdb->query("DELETE FROM module_tasks WHERE moduleID = '" . $mid . "' AND taskID = '" . $tid . "';");

header('Location: view-eps-module.php?caid=' . $mid);
?>