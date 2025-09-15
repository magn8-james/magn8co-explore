<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
if($unitType == 'First Day of Learning Question'){
	$inserted = $scdb->insert('cohort_marking_matrix',['cohortAimID' => $id, 'learnerID' => $lid, 'fdol' => 1]);
} else {
	$inserted = $scdb->insert('cohort_marking_matrix',['cohortAimID' => $id, 'learnerID' => $lid, 'aimTitleID' => $unitType, 'progress' => 'Completed']);
}
header('Location: update-matrix.php?cid='.$id.'&unitType='.$unitType);
end;
?>