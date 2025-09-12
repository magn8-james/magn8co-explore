<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM flg_data WHERE leadID = '0'");
foreach($leads as $lead){
	$inserted = $scdb->insert('leads',[
		'flgID' => $lead->flgID,
		'firstName' => $lead->firstName,
		'lastName' => $lead->lastName,
		'emailAddress' => $lead->email,
		'tel' => $lead->tel,
		'dob' => $lead->dob,
		'status' => $lead->status
	]);
	$lid = $scdb->get_results("SELECT * FROM leads WHERE flgID = '".$lead->flgID."' ORDER BY ID DESC", ARRAY_A)[0];
	$leadID = $lid['ID'];
	$updated = $scdb->query("UPDATE flg_data SET leadID = '".$leadID."' WHERE flgID = '".$lead->flgID."'");
	$inserted = $scdb->insert('onboarding_contact_details',[
		'leadID' => $leadID,
		'firstName' => $lead->firstName,
		'lastName' => $lead->lastName,
		'email' => $lead->email,
		'mobileTel' => $lead->tel,
		'homeTel' => $lead->tel2,
		'dob' => $lead->dob
	]);
	$inserted = $scdb->insert('onboarding_address',[
		'leadID' => $leadID,
		'line1' => $lead->address1,
		'line2' => $lead->address2,
		'line3' => $lead->address4,
		'postcode' => $lead->postcode
	]);
	
}

echo "DONE";
end;
?>