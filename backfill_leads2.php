<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM leads");
foreach($leads as $lead){
	$inserted = $scdb->insert('status_history',['leadID' => $lead->ID, 'status' => $lead->status, 'changeDate' => $lead->statusUpdate." 12:22:23", 'userID' => $auid]);
}

echo "DONE";
end;
?>