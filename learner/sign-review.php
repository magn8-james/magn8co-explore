<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$reviewID = isset($_GET['id']) ? addslashes($_GET['id']) : 0;
$cid = isset($_GET['cid']) ? addslashes($_GET['cid']) : 0;

$signature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $user->learnerID . "';");

$userDetails = $scdb->query("UPDATE learner_eps_reviews SET learnerSignature = '" . $signature . "' WHERE ID = '" . $reviewID . "';");

header("Location: learner-overview.php?cid=" . $cid);