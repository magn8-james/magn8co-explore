<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	$check = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	if($check){
		$updated = $scdb->query("UPDATE migration_main_data SET leadID = '".$check['ID']."' WHERE legacyID = '".$lead->legacyID."'");
	} else {
		$inserted = $scdb->insert('leads',['legacyID' => $lead->legacyID, 'firstName' => $lead->firstName, 'lastName' => $lead->lastName, 'emailAddress' => $lead->email, 'tel' => $lead->tel, 'dob' => $lead->dob]);
        $lastID = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
        $updated = $scdb->query("UPDATE migration_main_data SET leadID = '".$lastID['ID']."' WHERE legacyID = '".$lead->legacyID."'");
	}
	

}
?>