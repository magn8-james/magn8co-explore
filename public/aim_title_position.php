<?php
include 'load.php'; 
$position = $_POST['position'];
$i = 1;
// Update Orting Data 
foreach($position as $k=>$v){
	$updated = $scdb->query("UPDATE aim_titles SET position_order = $i WHERE ID = $v");
    $i++;
}