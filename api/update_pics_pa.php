<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM on_ilr");
foreach($leads as $lead){
	
	//CHECK FOR A RECORD
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_prior_attainments WHERE leadID = '".$lead->learnerID."'");
	if($check || $check >= 1){
		
		//UPDATE ONBOARDING ADDRESS
		$udpated = $scdb->query("UPDATE onboarding_prior_attainments SET maxLevel = '".$lead->priorAttainment."' WHERE leadID = '".$lead->learnerID."'");
		
	} else {
		
		//UPDATE ONBOARDING ADDRESS
		$inserted = $scdb->insert('onboarding_prior_attainments',[
			'leadID' => $lead->learnerID,
			'maxLevel' => $lead->priorAttainment
		]);
	}
	


}



echo "DONE";
end;
?>