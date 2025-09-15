<?php
include 'load.php';
$id = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$deleted = $scdb->query("UPDATE courses SET active = 0 WHERE ID = '" . $id . "'");
$deleted = $scdb->query("UPDATE course_cohorts SET active = 0 WHERE courseID = '" . $id . "'");
$deleted = $scdb->query("UPDATE learner_courses SET active = 0 WHERE courseID = '" . $id . "'");
header('Location: our-courses.php');
