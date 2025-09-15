<?php
include 'load.php'; 

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$deleted = $scdb->query("UPDATE eps_course_resources SET active = 0 WHERE ID = '" . $id . "';");
header('Location: edit-eps-course-resources.php?ccid=' . $cid);