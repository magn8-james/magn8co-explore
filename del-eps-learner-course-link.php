<?php
include 'load.php';

$linkID = isset($_GET['id']) ? $_GET['id'] : 0;
$courseID = isset($_GET['cid']) ? $_GET['cid'] : 0;

$updated = $scdb->query("DELETE FROM eps_learner_course_links WHERE ID = '" . $linkID . "';");

header("Location: view-learner-overview.php?cid=" . $courseID . "&tab=links");