<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM flg_data WHERE areaCode IS NOT NULL");

foreach($leads as $lead){
	
	
	$updated = $scdb->query("UPDATE leads SET 
		locationCourseCode = '".$lead->areaCode."'
		WHERE ID = '".$lead->leadID."'");
}

echo "DONE";
end;
?>