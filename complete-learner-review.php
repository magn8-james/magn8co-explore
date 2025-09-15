<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$rid = isset($_GET['rid']) ? $_GET['rid'] : 0;
$updated = $scdb->query("UPDATE learner_reviews SET completed = '1' WHERE ID = '".$rid."'");
header('Location: get-learner.php?id='.$id);
?>