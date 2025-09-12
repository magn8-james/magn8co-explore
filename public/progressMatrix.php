<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$check = $scdb->get_var("SELECT COUNT(*) FROM cohort_marking_matrix WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND aimTitleID = '".$unitType."'");
if($check){
	$updated = $scdb->query("UPDATE cohort_marking_matrix SET progress = 'In Progress' WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND aimTitleID = '".$unitType."'");
} else {
	$inserted = $scdb->insert('cohort_marking_matrix',['cohortAimID' => $id, 'learnerID' => $lid, 'aimTitleID' => $unitType, 'progress' => 'In Progress']);
}
header('Location: update-matrix.php?cid='.$id.'&unitType='.$unitType);
end;
?>