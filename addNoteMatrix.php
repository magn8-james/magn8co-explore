<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
if($unitType == 'First Day of Learning Question'){
	$updated = $scdb->query("UPDATE cohort_marking_matrix SET note = '".$_POST['note']."', userID = '".$auid."', noteDate = '".date('Y-m-d G:i:s')."' WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND fdol = '1'");
} else {
	$updated = $scdb->query("UPDATE cohort_marking_matrix SET note = '".$_POST['note']."', userID = '".$auid."', noteDate = '".date('Y-m-d G:i:s')."' WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND aimTitleID = '".$unitType."'");
}

header('Location: update-matrix.php?cid='.$id.'&unitType='.$unitType);
end;
?>