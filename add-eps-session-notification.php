<?php
include 'load.php';

$sessionID = isset($_POST['sessionID']) ? $_POST['sessionID'] : 0;

$inserted = $scdb->insert("eps_session_notifications",
[
    "sessionID" => $sessionID,
    "days" => 7
]);

echo $scdb->getInsert_Id();