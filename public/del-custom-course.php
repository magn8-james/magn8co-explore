<?php
include 'load.php'; 
$id = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$deleted = $scdb->query("UPDATE custom_courses SET active = 0 WHERE ID = '".$id."'");
header('Location: custom-courses.php');
?>