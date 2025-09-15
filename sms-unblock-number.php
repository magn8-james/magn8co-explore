<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$bid = isset($_GET['bid']) ? $_GET['bid'] : 0;
$deleted = $scdb->query("DELETE FROM sms_blocked_numbers WHERE ID = '" . $bid . "';");
header('Location: sms-overview.php');
?>