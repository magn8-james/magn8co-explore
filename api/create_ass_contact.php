<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE lastName != '' GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	//GET leadID
	$lid = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	
	// GET assID
	/*$assID = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$lid['ID']."'", ARRAY_A)[0];
	$aid = $assID['ID'];*/

	$contCheck = $scdb->get_var("SELECT * FROM onboarding_contact_details WHERE leadID = '".$lid['ID']."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE onboarding_contact_details SET firstName = '".$lead->firstName."', lastName = '".$lead->lastName."', dob = '".$lead->dob."', gender = '".$lead->gender."', mobileTel = '".$lead->tel."', email = '".$lead->email."', ulNumber = '".$lead->uln."', niNumber = '".$lead->nin."' WHERE leadID = '".$lid['ID']."'");
	} else {
		$inserted = $scdb->insert('onboarding_contact_details',['leadID' => $lid['ID'], 'firstName' => $lead->firstName, 'lastName' => $lead->lastName, 'dob' => $lead->dob, 'gender' => $lead->gender, 'mobileTel' => $lead->tel, 'email' => $lead->email, 'ulNumber' => $lead->uln, 'niNumber' => $lead->nin]);
	}
	
	$contCheck = $scdb->get_var("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '".$lid['ID']."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE onboarding_equal_opportunities SET ethnicity = '".$lead->ethnicity."' WHERE leadID = '".$lid['ID']."'");
	} else {
		$inserted = $scdb->insert('onboarding_equal_opportunities',['leadID' => $lid['ID'], 'ethnicity' => $lead->ethnicity]);
	}

}
?>