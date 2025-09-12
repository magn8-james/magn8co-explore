<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510 WHERE ILRLearnerDisability = 'Learner considers themself to have a learning difficulty and/or disability and/or health problem'");
foreach($leads as $lead){
	
	if($lead->ILRLearnLLDDs != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs]);	
		}
	}
	if($lead->ILRLearnLLDDs2 != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs2."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs2]);	
		}
	}
	if($lead->ILRLearnLLDDs3 != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs3."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs3]);	
		}
	}
	if($lead->ILRLearnLLDDs4 != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs4."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs4]);	
		}
	}
	if($lead->ILRLearnLLDDs5 != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs5."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs5]);	
		}
	}
	if($lead->ILRLearnLLDDs6 != ''){
		$check = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->ILRLearnLLDDs6."'");
		if(!$check){
			$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lead->leadID, 'healthProblemID' => $lead->ILRLearnLLDDs6]);	
		}
	}
	if($lead->ILRLearnPrimLLDD != ''){
		$primary = $scdb->get_var("SELECT ID FROM onboarding_health_problems WHERE healthProblemID = '".$lead->ILRLearnPrimLLDD."' AND leadID = '".$lead->leadID."'");
		$updated = $scdb->query("UPDATE onboarding_health_problems SET isPrimary = '1' WHERE ID = '".$primary."'");
	}
}



echo "DONE";
end;
?>