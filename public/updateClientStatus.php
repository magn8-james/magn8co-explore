<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load-hub.php'; 
$updated = $scdb->query("UPDATE supportClients SET status = " . $_POST['newValue'] . " WHERE ID = " . $_POST['clientID'] . ";");
?>