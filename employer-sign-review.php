<?php
include 'load.php';

$reviewID = isset($_GET['id']) ? addslashes($_GET['id']) : 0;
$cid = isset($_GET['cid']) ? addslashes($_GET['cid']) : 0;
$signature = $scdb->get_var("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';");

$updated = $scdb->query("UPDATE learner_eps_reviews SET employerSignature = '" . $signature . "' WHERE ID = '" . $reviewID . "';");

header("Location: view-learner-overview.php?cid=" . $cid . "&tab=reviews");