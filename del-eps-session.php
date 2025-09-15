<?php
include 'load.php';

$sessionID = isset($_POST['sessionID']) ? $_POST['sessionID'] : 0;
$deleted = $scdb->query("DELETE FROM eps_cohort_sessions WHERE ID = '" . $sessionID . "';");

echo true;