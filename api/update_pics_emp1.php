<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM on_ilr");
foreach($leads as $lead){
	
	//CHECK FOR A RECORD
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employment WHERE leadID = '".$lead->learnerID."'");
	if($check || $check >= 1){
		
		//UPDATE ONBOARDING ADDRESS
		$udpated = $scdb->query("UPDATE onboarding_employment SET employmentCode = '".$lead->employmentStatus."', selfEmployed = '".$lead->selfEmploymentIndicator."' WHERE leadID = '".$lead->learnerID."'");
		
	} else {
		
		//UPDATE ONBOARDING ADDRESS
		$inserted = $scdb->insert('onboarding_employment',[
			'leadID' => $lead->learnerID,
			'employmentCode' => $lead->employmentStatus,
			'selfEmployed' => $lead->selfEmploymentIndicator
		]);
	}
	


}



echo "DONE";
end;
?>