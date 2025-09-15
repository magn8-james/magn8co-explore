<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['uid']) ? $_GET['uid'] : NULL;
$updated = $scdb->query("UPDATE admin_users SET active = '1' WHERE userID = '".$id."'");
header('Location: view-users.php');
end;
?>