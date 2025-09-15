<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$regDate = isset($_GET['regDate']) ? $_GET['regDate'] : 0;
$sessionType = isset($_GET['sessionType']) ? $_GET['sessionType'] : 0;
$sessionLength = isset($_GET['sessionLength']) ? $_GET['sessionLength'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$regID = isset($_GET['regID']) ? $_GET['regID'] : NULL;
$inserted = $scdb->insert('cohort_aim_register',['cohortAimID' => $id, 'learnerID' => $lid, 'sessionType' => $sessionType, 'sessionLength' => $sessionLength, 'regDate' => $regDate, 'attended' => 'Present']);
header('Location: take-register.php?cid='.$id."&regDate=".$regDate.'&sessionType='.$sessionType.'&sessionLength='.$sessionLength);
end;
?>