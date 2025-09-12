<?php
include '../load_api.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE lldd = '1'");
foreach($leads as $lead){
	$check = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."'", ARRAY_A)[0];
	if($check){
		$cus = getCustomer($check['leadID']);
		echo $cus['firstName'].' '.$cus['lastName'].'<br>';
		//$updated = $scdb->query("UPDATE onboarding_lldd_health SET lldd = '1' WHERE leadID = '".$check['leadID']."'");
	}
}

//$leads = $scdb->get_results("SELECT * FROM on_ilr");
//foreach($leads as $lead){
//	$check = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '".$lead->learnerID."'", ARRAY_A)[0];
//	if($check){
////		$cus = getCustomer($check['leadID']);
////		echo $cus['firstName'].' '.$cus['lastName'].' - '.$check['leadID'].'<br>';
//		$updated = $scdb->query("UPDATE on_ilr SET lldd = '".$check['lldd']."' WHERE learnerID = '".$check['leadID']."'");
//	}
//}

echo "DONE";
end;
?>