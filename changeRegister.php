<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$regDate = isset($_GET['regDate']) ? $_GET['regDate'] : 0;
$sessionType = isset($_GET['sessionType']) ? $_GET['sessionType'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$regID = isset($_GET['regID']) ? $_GET['regID'] : NULL;
$deleted = $scdb->query("DELETE FROM cohort_aim_register WHERE ID = $regID");
header('Location: take-register.php?cid='.$id."&regDate=".$regDate.'&sessionType='.$sessionType);
end;
?>