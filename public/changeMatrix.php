<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
if($unitType == 'First Day of Learning Question'){
	$deleted = $scdb->query("DELETE FROM cohort_marking_matrix WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND fdol = '1'");
} else {
	$deleted = $scdb->query("DELETE FROM cohort_marking_matrix WHERE cohortAimID = '".$id."' AND learnerID = '".$lid."' AND aimTitleID = '".$unitType."'");
}
header('Location: update-matrix.php?cid='.$id.'&unitType='.$unitType);
end;
?>