<?php
include 'load.php'; 
$id = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$deleted = $scdb->query("UPDATE eps_courses SET active = 0 WHERE ID = '".$id."'");
header('Location: eps-courses.php');
?>