<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$nationalities = $scdb->get_results("SELECT * FROM nationalities;");
foreach($nationalities as $nationality){
	$capitalised = ucfirst($nationality->nationality);
	
	$updated = $scdb->query("UPDATE nationalities SET nationality = '" . $capitalised . "' WHERE ID = '" . $nationality->ID . "';");
}
?>