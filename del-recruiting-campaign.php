<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$deleted = $scdb->query("DELETE FROM recruiting_campaigns WHERE ID = '" . $id . "';");
header('Location: recruiting.php');
end;
?>