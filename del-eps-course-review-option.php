<?php
include 'load.php';

$optionID = isset($_POST['ID']) ? $_POST['ID'] : 0;

$updated = $scdb->query("UPDATE eps_course_review_options SET active = '0' WHERE ID = '" . $optionID . "';");

echo true;