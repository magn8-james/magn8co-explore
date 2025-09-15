<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ms = $scdb->get_results("SELECT * FROM cohort_aims_milestone_results WHERE ID = '".$id."'", ARRAY_A)[0];
$learnerID = $ms['learnerID'];
$aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '".$ms['aimID']."'");
$deleted = $scdb->query("DELETE FROM cohort_aims_milestone_results WHERE ID = '".$id."'");
$deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND LearnAimRef = '".$aimRef."'");

header('Location: view-learner.php');
?>