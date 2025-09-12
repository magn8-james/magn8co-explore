<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$criteriaID = $_POST['id'];

$criteria = $scdb->get_var("SELECT status FROM learner_criteria WHERE ID = '" . $criteriaID . "';");

if (isset($criteria) && $criteria == "0")
{
    $scdb->query("UPDATE learner_criteria SET status = 1 WHERE ID = '" . $criteriaID . "';");
}
else if (isset($criteria) && $criteria == "1")
{
    $scdb->query("UPDATE learner_criteria SET status = 0 WHERE ID = '" . $criteriaID . "';");
}