<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510");
foreach($leads as $lead){
	//POPULATE ANY VARIABLES
	$pa = str_replace(':','',$lead->PriorAttain);
	
	if($lead->ILRLearnerDisability == 'Learner does not consider themself to have a learning difficulty and/or disability and/or health problem'){ $lldd = 2; }
	elseif($lead->ILRLearnerDisability == 'Learner considers themself to have a learning difficulty and/or disability and/or health problem'){ $lldd = 1; }
	elseif($lead->ILRLearnerDisability == 'No information provided by the learner'){ $lldd = 9; }
	else { $lldd = 0; }
	
	if($lead->ILREmployStatus1LOU == 'Learner has been unemployed for less than 6 months'){ $lou = 1; }
	elseif($lead->ILREmployStatus1LOU == 'Learner has been unemployed for 6 to 11 months'){ $lou = 2; }
	elseif($lead->ILREmployStatus1LOU == 'Learner has been unemployed for 12 to 23 months'){ $lou = 3; }
	elseif($lead->ILREmployStatus1LOU == 'Learner has been unemployed for 24 to 35 months'){ $lou = 4; }
	elseif($lead->ILREmployStatus1LOU == 'Learner has been unemployed for 36 months or more'){ $lou = 5; }
	else { $lou = 0; }
	
	if($lead->ILREmployStatus1BSI == 'Learner is in receipt of Universal Credit'){ $bsi = 4; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Job Seekers Allowance (JSA)'){ $bsi = 1; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of other state benefits'){ $bsi = 6; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Employment and Support Allowance (all categories)'){ $bsi = 5; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of another state benefit other than JSA, Universal Credit or ESA (WRAG)'){ $bsi = 3; }
	elseif($lead->ILREmployStatus1BSI == 'Learner is in receipt of Employment and Support Allowance - Work Related Activity Group (ESA WRAG)'){ $bsi = 2; }
	else { $bsi = 0; }
	
	if($lead->ILREmployStatus1LOE == 'Learner has been employed for up to 3 months'){ $loe = 1; }
	elseif($lead->ILREmployStatus1LOE == 'Learner has been employed for 4 to 6 months'){ $loe = 2; }
	elseif($lead->ILREmployStatus1LOE == 'Learner has been employed for 7 to 12 months'){ $loe = 3; }
	elseif($lead->ILREmployStatus1LOE == 'Learner has been employed for more than 12 months'){ $loe = 4; }
	else { $loe = 0; }
	
	if($lead->ILREmployStatus1EII == 'Learner is employed for 0 to 10 hours per week'){ $eii = 5; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for 11 to 20 hours per week'){ $eii = 6; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for 21 to 30 hours per week'){ $eii = 7; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for 31+ hours per week'){ $eii = 8; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for less than 16 hours per week'){ $eii = 2; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for 16 - 19 hours per week'){ $eii = 3; }
	elseif($lead->ILREmployStatus1EII == 'Learner is employed for 20 hours or more per week'){ $eii = 4; }
	else { $eii = 0; }
	
	if($lead->ILREmpStatus1SEI == 'Learner is self-employed'){ $sei = 1; } else { $sei = 0; }
	
	//CHECK on_ilr
	$check = $scdb->get_var("SELECT COUNT(*) FROM on_ilr WHERE learnerID = '".$lead->leadID."'");
	if($check && $check == 1){
		
		$updated = $scdb->query("UPDATE on_ilr SET picsID = '".$lead->LearnRefNum."', uln = '".$lead->LRSUniqueLearnNum."', familyName = '".$lead->Surname."', givenName = '".$lead->FirstName."', dob = '".$lead->DOB."', ethnicity = '".$lead->Ethnicity."', gender = '".$lead->Sex."', priorAttainment = '".$pa."', lldd = '".$lldd."', postcodePrior = '".$lead->Postcode."', postcode = '".$lead->Postcode."', AddLine1 = '".addslashes($lead->Address1)."', employmentStatus = '".$lead->ILREmployStat."', selfEmploymentIndicator = '".$sei."', lengthUnemployment = '".$lou."', benefitsStatusIndicator = '".$bsi."', lengthEmployment = '".$loe."', employmentIntensityIndicator = '".$eii."' WHERE learnerID = '".$lead->leadID."'");
		$onIlrID = $scdb->get_var("SELECT ID FROM on_ilr WHERE learnerID = '".$lead->leadID."'");
		
	} else {
		$inserted = $scdb->insert('on_ilr',[
			'learnerID' => $lead->leadID,
			'picsID' => $lead->LearnRefNum,
			'uln' => $lead->LRSUniqueLearnNum,
			'familyName' => $lead->Surname,
			'givenName' => $lead->FirstName,
			'dob' => $lead->DOB,
			'ethnicity' => $lead->Ethnicity,
			'gender' => $lead->Sex,
			'priorAttainment' => $pa,
			'lldd' => $lldd,
			'postcodePrior' => $lead->Postcode,
			'postcode' => $lead->Postcode,
			'AddLine1' => addslashes($lead->Address1),
			'employmentStatus' => $lead->ILREmployStat,
			'selfEmploymentIndicator' => $sei,
			'lengthUnemployment' => $lou,
			'benefitsStatusIndicator' => $bsi,
			'lengthEmployment' => $loe,
			'employmentIntensityIndicator' => $eii
		]);
		$onIlrID = $scdb->get_var("SELECT ID FROM on_ilr WHERE learnerID = '".$lead->leadID."'");
	}
	
	//UPDATE THE UPDATED FLAG 
	$updated = $scdb->query("UPDATE magn8fulldataexport2510 SET onIlrID = '".$onIlrID."' WHERE ID = '".$lead->ID."'");

}



echo "DONE";
end;
?>