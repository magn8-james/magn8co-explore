<?php
include 'load.php';

$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;

$updated = $scdb->query("UPDATE ia_questions SET active = 0 WHERE ID = '" . $questionID . "';");

echo true;