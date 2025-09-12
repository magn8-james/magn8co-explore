<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM PICSFull20241008");
foreach($leads as $lead){
	//POPULATE ANY VARIABLES

	
	if($lead->ILREmployStatus1BSI == 'Learner is in receipt of Universal Credit'){ $bsi = 4; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Job Seekers Allowance (JSA)'){ $bsi = 1; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of other state benefits'){ $bsi = 6; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Employment and Support Allowance (all categories)'){ $bsi = 5; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of another state benefit other than JSA, Universal Credit or ESA (WRAG)'){ $bsi = 3; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Employment and Support Allowance - Work Related Activity Group (ESA WRAG)'){ $bsi = 2; }
	else { $bsi = 0; }
	
	
		
		$updated = $scdb->query("UPDATE on_ilr SET benefitsStatusIndicator = '".$bsi."' WHERE learnerID = '".$lead->leadID."'");
		
	


}



echo "DONE";
end;
?>