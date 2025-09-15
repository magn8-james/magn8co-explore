<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$time = isset($_POST['time']) ? addslashes($_POST['time']) : date('Y-m-d H:i:s');
$title = isset($_POST['title']) ? addslashes($_POST['title']) : '';
$notes = isset($_POST['notes']) ? addslashes($_POST['notes']) : '';
$learnerID = isset($_POST['learnerSelect']) ? addslashes($_POST['learnerSelect']) : 0;
$page = isset($_POST['page']) ? $_POST['page'] : 'index.php';

$inserted = $scdb->insert('user_tasks',
[
	'userID' => $auid,
	'time' => $time,
	'title' => $title,
	'notes' => $notes,
	'learnerID' => $learnerID
]);

header('Location: ' . $page);
?>