<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE uln != '' ORDER BY ID ASC");
foreach($leads as $lead){
	$check = $scdb->get_var("SELECT COUNT(learnerID) FROM on_ilr WHERE learnerID = '".$lead->leadID."'");
	if(!$check){
		$louCheck = $scdb->get_var("SELECT esmCode FROM migration_main_data WHERE leadID = '".$lead->leadID."' AND esmType = 'LOU'");
		if(!$louCheck) { $lou = 0; } else { $lou = $louCheck; }
		$bsiCheck = $scdb->get_var("SELECT esmCode FROM migration_main_data WHERE leadID = '".$lead->leadID."' AND esmType = 'BSI'");
		if(!$bsiCheck) { $bsi = 0; } else { $bsi = $bsiCheck; }
		$seiCheck = $scdb->get_var("SELECT esmCode FROM migration_main_data WHERE leadID = '".$lead->leadID."' AND esmType = 'SEI'");
		if(!$seiCheck) { $sei = 0; } else { $sei = $seiCheck; }
		$loeCheck = $scdb->get_var("SELECT esmCode FROM migration_main_data WHERE leadID = '".$lead->leadID."' AND esmType = 'LOE'");
		if(!$loeCheck) { $loe = 0; } else { $loe = $loeCheck; }
		$eiiCheck = $scdb->get_var("SELECT esmCode FROM migration_main_data WHERE leadID = '".$lead->leadID."' AND esmType = 'EII'");
		if(!$eiiCheck) { $eii = 0; } else { $eii = $eiiCheck; }
		$inserted = $scdb->insert('on_ilr',[
			'learnerID' => $lead->leadID,
			'picsID' => $lead->legacyID,
			'uln' => $lead->uln,
			'familyName' => $lead->lastName,
			'givenName' => $lead->firstName,
			'dob' => $lead->dob,
			'ethnicity' => $lead->ethnicity,
			'gender' => $lead->gender,
			'priorAttainment' => $lead->priorLevel,
			'lldd' => $lead->lldd,
			'postcodePrior' => $lead->postcode,
			'postcode' => $lead->postcode,
			'AddLine1' => $lead->add1,
			'employmentStatus' => $lead->empStat,
			'lengthUnemployment' => $lou,
			'benefitsStatusIndicator' => $bsi,
			'selfEmploymentIndicator' => $sei,
			'lengthEmployment' => $loe,
			'employmentIntensityIndicator' => $eii
		]);
	}
}
?>