<?php
include 'load.php'; 
$position = $_POST['position'];
$i = 1;
// Update Orting Data 
foreach($position as $k=>$v){
	$updated = $scdb->query("UPDATE training_status SET ordering = $i WHERE ID = $v");
    $i++;
}