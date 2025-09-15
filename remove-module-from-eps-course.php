<?php
include 'load.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$deleted = $scdb->query("DELETE FROM eps_course_modules WHERE ID = '" . $id . "';");
header('Location: edit-eps-course.php?ccid=' . $ccid);