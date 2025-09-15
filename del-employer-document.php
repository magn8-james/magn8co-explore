<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$eid = isseT($_GET['eid']) ? $_GET['eid'] : 0;
$deleted = $scdb->query("DELETE FROM employer_docs WHERE ID = '".$id."'");
header('Location: view-employer.php?eid='.$eid);
?>