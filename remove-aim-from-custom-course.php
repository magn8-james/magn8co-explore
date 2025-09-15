<?php
include 'load.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$deleted = $scdb->query("DELETE FROM custom_course_aims WHERE ID = '" . $id . "';");
header('Location: edit-custom-course.php?ccid=' . $ccid);