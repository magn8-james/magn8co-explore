<?php
include 'load.php'; 
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$deleted = $scdb->query("UPDATE commercial_course_cohorts SET active = 0 WHERE ID = '".$cid."'");
header('Location: view-commercial-course.php?ccid='.$ccid);
?>