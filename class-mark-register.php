<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$cid = isset($_GET['cid']) ? $_GET['cid'] : NULL;
$gid = isset($_GET['gid']) ? $_GET['gid'] : NULL;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$s = isset($_GET['s']) ? $_GET['s'] : NULL;
$attended = isset($_GET['attended']) ? $_GET['attended'] : '';
$updated = $scdb->query("UPDATE leads SET attended = 'Y' WHERE ID = '".$cid."'");
$updated = $scdb->query("UPDATE class_attendance SET attended = $attended WHERE classID = $gid AND leadID = $cid");
header('Location: view-assessment-group.php?gid='.$gid.'&id='.$id.'&s='.$s);
?>