<?php
include 'load.php';

$optionID = isset($_POST['optionID']) ? addslashes($_POST['optionID']) : 0;

$updated = $scdb->query("UPDATE ia_question_options SET active = 0 WHERE ID = '" . $optionID . "';");

echo true;