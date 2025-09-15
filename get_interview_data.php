<?php

include "load.php";
if (isset($_GET['interviewID'])) {
    $interviewID = $_GET['interviewID'];
    $interviewData = $scdb->get_row("SELECT * FROM learner_interviews WHERE ID = " . $interviewID);

    echo json_encode($interviewData);
    exit;
}
