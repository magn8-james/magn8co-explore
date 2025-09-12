<?php
include 'load.php';

$title = isset($_POST['title']) ? $_POST['title'] : 0;
$listID = isset($_POST['listID']) ? $_POST['listID'] : 0;

$updated = $scdb->query("UPDATE sms_campaign_lists SET title = '" . $title . "' WHERE ID = '" . $listID . "';");

echo true;