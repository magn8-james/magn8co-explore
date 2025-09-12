<?php
include 'load.php'; 
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$deleted = $scdb->query("UPDATE prison_course_cohorts SET active = 1 WHERE ID = '".$ccid."'");
header('Location: view-prison-course.php?ccid='.$cid);
?>