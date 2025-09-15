<?php
include 'load.php';

$lcid = isset($_GET['lcid']) ? $_GET['lcid'] : 0;
$current = $scdb->get_row("SELECT cohortID, actual FROM learner_courses WHERE ID = '" . $lcid . "';");
$new = $current->actual == 1 ? 0 : 1;

$updated = $scdb->query("UPDATE learner_courses SET
    actual = '" . $new . "'
    WHERE ID = '" . $lcid . "';"
);

header("Location: view-cohort.php?cid=" . $current->cohortID);