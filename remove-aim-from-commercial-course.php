<?php
include 'load.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$deleted = $scdb->query("DELETE FROM commercial_course_aims WHERE ID = '" . $id . "';");
header('Location: edit-commercial-course.php?ccid=' . $ccid);