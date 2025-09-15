<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['tid']) ? $_GET['tid'] : NULL;
$aid = isset($_GET['aid']) ? $_GET['aid'] : NULL;
$updated = $scdb->query("DELETE FROM aim_titles WHERE ID = '".$id."'");
header('Location: view-aim.php?aid=' . $aid);
?>