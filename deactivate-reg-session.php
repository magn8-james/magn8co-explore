<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$updated = $scdb->query("UPDATE register_sessions SET active = '0' WHERE ID = '".$id."'");
header('Location: system-settings.php#register_sessions');
end;
?>