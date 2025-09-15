<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$updated = $scdb->query("UPDATE interview_status SET active = '1' WHERE ID = '".$id."'");
header('Location: ats-settings.php#interview_status');
end;
?>