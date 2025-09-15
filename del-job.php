<?php
include 'load.php'; 

$id = isset($_GET['jid']) ? $_GET['jid'] : 0;
$page = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'job-board.php';

$deleted = $scdb->query("UPDATE jobs SET active = 0 WHERE ID = '" . $id . "';");

header('Location: ' . $page);
?>