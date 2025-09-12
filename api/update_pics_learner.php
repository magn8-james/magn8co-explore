<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510 WHERE leadID != '0'");
foreach($leads as $lead){
	//POPULATE ANY VARIABLES
	
	if($lead->Telephone != '' && $lead->Mobile == ''){ $tel = $lead->Telephone; } elseif($lead->Mobile != ''){ $tel = $lead->Mobile; } else { $tel = ''; }
	$title = $scdb->get_var("SELECT ID FROM titles WHERE title = '".$lead->Title."'");
	if(!$title){ $title = 0; }
	$leadID = $lead->leadID;
	$newLID = 0;
	
	//UPDATE LEADS
	if($leadID != 0){
		$updated = $scdb->query("UPDATE leads SET firstName = '".addslashes($lead->FirstName)."', lastName = '".addslashes($lead->Surname)."', emailAddress = '".$lead->Email."', tel = '".$tel."', dob = '".$lead->DOB."', postcode = '".$lead->Postcode."', picsID = '".$lead->LearnRefNum."' WHERE ID = '".$leadID."'");
	} else {
		$inserted = $scdb->insert('leads',[
			'picsID' => $lead->LearnRefNum,
			'firstName' => addslashes($lead->FirstName),
			'lastName' => addslashes($lead->Surname),
			'emailAddress' => $lead->Email,
			'tel' => $tel,
			'dob' => $lead->DOB,
			'postcode' => $lead->Postcode
		]);
		$newLID = $scdb->get_var("SELECT ID FROM leads WHERE emailAddress = '".$lead->Email."'");
		$udpated = $scdb->query("UPDATE magn8fulldataexport2510 SET leadID = '".$newLID."' WHERE ID = '".$lead->ID."'");
	}
	
	if($newLID != 0){ $leadID = $newLID; }
	echo $lead->ID.": ".$leadID."<br>";
	//UPDATE ONBOARDING CONTACT
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID = '".$leadID."'");
	if($check >= 1 && $check){
		$udpated = $scdb->query("UPDATE onboarding_contact_details SET titleID = '".$title."', firstName = '".addslashes($lead->FirstName)."', lastName = '".addslashes($lead->Surname)."', email = '".$lead->Email."', homeTel = '".$lead->Telephone."', mobileTel = '".$lead->Mobile."', dob = '".$lead->DOB."', gender = '".$lead->Sex."', ulNumber = '".$lead->LRSUniqueLearnNum."', niNumber = '".$lead->NINum."' WHERE leadID = '".$lead->leadID."'");
	} else {
		$inserted = $scdb->insert('onboarding_contact_details',[
			'leadID' => $leadID,
			'titleID' => $title,
			'firstName' => addslashes($lead->FirstName),
			'lastName' => addslashes($lead->Surname),
			'email' => $lead->Email,
			'homeTel' => $lead->Telephone,
			'mobileTel' => $lead->Mobile,
			'dob' => $lead->DOB,
			'gender' => $lead->Sex,
			'ulNumber' => $lead->LRSUniqueLearnNum,
			'niNumber' => $lead->NINum
		]);
	}
	
	
	//UPDATE THE UPDATED FLAG 
	//$updated = $scdb->query("UPDATE magn8fulldataexport2510 SET learnerUpdate = '1' WHERE ID = '".$lead->ID."'");

}



echo "DONE";
end;
?>