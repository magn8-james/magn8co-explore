<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$emails = $scdb->get_results("SELECT ID, subject FROM emails");
foreach($emails as $email){
	$scdb->query("UPDATE emails SET title = '" . addslashes($email->subject) . "' WHERE ID = '" . $email->ID . "';");
}
?>