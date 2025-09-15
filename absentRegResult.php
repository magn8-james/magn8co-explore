<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$regDate = isset($_GET['regDate']) ? $_GET['regDate'] : 0;
$sessionType = isset($_GET['sessionType']) ? $_GET['sessionType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$inserted = $scdb->insert('cohort_aim_register',['cohortAimID' => $id, 'learnerID' => $lid, 'sessionType' => $sessionType, 'regDate' => $regDate, 'attended' => $_POST['absenceType'], 'reason' => $_POST['absenceReason']]);
header('Location: take-register.php?cid='.$id."&regDate=".$regDate.'&sessionType='.$sessionType);
end;
?>