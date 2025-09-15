<?php
include 'load.php'; 
$id = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$deleted = $scdb->query("UPDATE commercial_courses SET active = 0 WHERE ID = '".$id."'");
header('Location: commercial-courses.php');
?>