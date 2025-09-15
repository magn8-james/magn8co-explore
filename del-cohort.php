<?php
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$tcid = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$deleted = $scdb->query("UPDATE course_cohorts SET active = 0 WHERE ID = '" . $id . "'");
header('Location: view-course.php?tcid=' . $tcid);
