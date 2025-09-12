<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510");
foreach($leads as $lead){
	
	//CHECK FOR A RECORD
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_address WHERE leadID = '".$lead->leadID."'");
	if($check || $check >= 1){
		
		//UPDATE ONBOARDING ADDRESS
		$udpated = $scdb->query("UPDATE onboarding_address SET line1 = '".addslashes($lead->Address1)."', line2 = '".addslashes($lead->Address2)."', line3 = '".addslashes($lead->Address3)."', postcode = '".addslashes($lead->Postcode)."' WHERE leadID = '".$lead->leadID."'");
		
	} else {
		
		//UPDATE ONBOARDING ADDRESS
		$inserted = $scdb->insert('onboarding_address',[
			'leadID' => $lead->leadID,
			'line1' => addslashes($lead->Address1),
			'line2' => addslashes($lead->Address2),
			'line3' => addslashes($lead->Address3),
			'postcode' => addslashes($lead->Postcode)
		]);
	}
	
	//UPDATE THE UPDATED FLAG 
	//$updated = $scdb->query("UPDATE PICSFull20241008 SET learnerUpdate = '0' WHERE ID = '".$lead->ID."'");

}



echo "DONE";
end;
?>