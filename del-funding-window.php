<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$deleted = $scdb->query("DELETE FROM funding_windows WHERE ID = '".$id."'");
header('Location: view-funder.php');
end;
?>