<?php
include 'load.php';

$criteriaID = isset($_POST['criteriaID']) ? $_POST['criteriaID'] : 0;

$updated = $scdb->query("UPDATE eps_course_criteria_tasks SET active = '0' WHERE ID = '" . $criteriaID . "';");

echo true;