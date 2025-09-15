<?php
include 'load.php'; 
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;
$deleted = $scdb->query("UPDATE prison_courses SET active = 0 WHERE ID = '".$id."'");
header('Location: prison-courses.php');