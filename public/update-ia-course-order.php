<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : 0;
$order = isset($_POST['order']) ? $_POST['order'] : [];

foreach ($order as $key => $course) 
{
    $updated = $scdb->query("UPDATE ia_courses SET ordering = '" . $key . "' WHERE ID = '" . $course . "';");
}

echo true;