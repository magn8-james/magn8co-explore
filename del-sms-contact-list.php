<?php
include 'load.php'; 

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$deleted = $scdb->query("UPDATE sms_campaign_lists SET active = 0 WHERE ID = '" . $id . "';");
header('Location: sms-overview.php');