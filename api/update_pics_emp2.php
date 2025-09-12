<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM on_ilr");
foreach($leads as $lead){
	
	//CHECK FOR A RECORD
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employed WHERE leadID = '".$lead->learnerID."'");
	if($check || $check >= 1){
		
		//UPDATE ONBOARDING ADDRESS
		$udpated = $scdb->query("UPDATE onboarding_employed SET employmentLength = '".$lead->lengthEmployment."', hoursWorked = '".$lead->employmentIntensityIndicator."', selfEmployed = '".$lead->selfEmploymentIndicator."' WHERE leadID = '".$lead->learnerID."'");
		
	} else {
		
		//UPDATE ONBOARDING ADDRESS
		$inserted = $scdb->insert('onboarding_employed',[
			'leadID' => $lead->learnerID,
			'employmentLength' => $lead->lengthEmployment,
			'hoursWorked' => $lead->employmentIntensityIndicator,
			'selfEmployed' => $lead->selfEmploymentIndicator
		]);
	}
	


}



echo "DONE";
end;
?>