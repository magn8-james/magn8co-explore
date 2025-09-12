<?php
include '../../load_api.php'; 
session_start();
$sid = isset($_GET['ls']) ? $_GET['ls'] : 0;
$stCheck = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '".$sid."'", ARRAY_A)[0];
if($stCheck['categoryID'] == 20){
	$st = 1;
} else { 
	$st = 0; 
}
$_SESSION['sid'] = $sid;
$_SESSION['st'] = $st;
header('Location: ../');
?>