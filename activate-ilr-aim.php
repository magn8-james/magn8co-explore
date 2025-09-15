<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['aid']) ? $_GET['aid'] : NULL;
$updated = $scdb->query("UPDATE on_ilr_aims SET active = '1' WHERE ID = '".$id."'");
header('Location: removed-from-ilr.php');
end;
?>