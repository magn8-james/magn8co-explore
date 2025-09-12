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

	$learnerID = $lid['ID'];
	
	$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	$eth = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	
	$uln = $cont['ulNumber'];
	$familyName = $cont['lastName'];
	$givenName = $cont['firstName'];
	$dob = $cont['dob'];
	$ethnicity = $eth['ethnicity'];
	$gender = $cont['gender'];
	
	$add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	
	$postcode = $add['postcode'];
	$AddLine1 = $add['line1'];
	
	$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	$priorAttainment = $pa['maxLevel'];
	
	$lldds = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	$lldd = $lldds['lldd'];
	
	$empStat = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
	$employmentStatus = $empStat['employmentCode'];
	
	if($employmentStatus == 11 || $employmentStatus == 12){
		
		$selfEmploymentIndicator = 0;
		$lengthEmployment = 0;
		$eii = 0;
		
		$unemp = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
		
		$lengthUnemployment = $unemp['unemploymentLength'];
		$bsi = $unemp['benefits'];
		
	} else {
		
		$lengthUnemployment = 0;
		$bsi = 0;
		
		$emp = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
		
		$selfEmploymentIndicator = 0;
		$lengthEmployment = $emp['employmentLength'];
		$eii = $emp['hoursWorked'];

	}
	
	$getFFI = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND famType = 'FFI'", ARRAY_A)[0];
	$ffi = $getFFI['famCode'];
	
	$getSOF = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND famType = 'SOF'", ARRAY_A)[0];
	$sof = $getSOF['famCode'];
	
	
	$contCheck = $scdb->get_var("SELECT * FROM on_ilr WHERE learnerID = '".$learnerID."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE on_ilr SET uln = '".$uln."', familyName = '".$familyName."', givenName = '".$givenName."', dob = '".$dob."', ethnicity = '".$ethnicity."', gender = '".$gender."', priorAttainment = '".$priorAttainment."', lldd = '".$lldd."', postcodePrior = '".$postcode."', postcode = '".$postcode."', AddLine1 = '".$AddLine1."', employmentStatus = '".$employmentStatus."', lengthUnemployment = '".$lengthUnemployment."', benefitsStatusIndicator = '".$bsi."', selfEmployedIndicator = '".$selfEmploymentIndicator."', lengthEmployment = '".$lengthEmployment."', employmentIntensityIndicator = '".$eii."' WHERE learnerID = '".$learnerID."'");
	} else {
		$inserted = $scdb->insert('on_ilr',['learnerID' => $learnerID, 'uln' => $uln, 'familyName' => $familyName, 'givenName' => $givenName, 'dob' => $dob, 'ethnicity' => $ethnicity, 'gender' => $gender, 'priorAttainment' => $priorAttainment, 'lldd' => $lldd, 'postcodePrior' => $postcode, 'postcode' => $postcode, 'AddLine1' => $AddLine1, 'employmentStatus' => $employmentStatus, 'lengthUnemployment' => $lengthUnemployment, 'benefitsStatusIndicator' => $bsi, 'selfEmploymentIndicator' => $selfEmploymentIndicator, 'lengthEmployment' => $lengthEmployment, 'employmentIntensityIndicator' => $eii]);
	}
	
	$onID = $scdb->get_results("SELECT * FROM on_ilr WHERE learnerID = '".$learnerID."'", ARRAY_A)[0];
	$onIlrID = $onID['ID'];
	
	$aims = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' GROUP BY aimRef");
	foreach($aims as $aim){
		
		$aimcheck = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$onIlrID."' AND LearnAimRef = '".$aim->aimRef."'", ARRAY_A)[0];
		
		if(!$aimcheck){
			
			$inserted = $scdb->insert('on_ilr_aims',['onIlrID' => $onIlrID, 'LearnAimRef' => $aim->aimRef, 'aimSeqNumber' => $aim->aimSeq, 'aimType' => $aim->aimType, 'deliveryPostcode' => $aim->delPostcode, 'startDate' => $aim->learnStartDate, 'endDate' => $aim->learnEndDate, 'fundingModel' => $aim->fundModel, 'programmeType' => $aim->progType, 'completionStatus' => $aim->compStatus, 'outcome' => $aim->outcome, 'LearnActEndDate' => $aim->LearnActEndDate, 'sof' => $sof, 'ffi' => $ffi, 'contractRef' => $aim->ConRefNumber]);

            //$aimID = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$onIlrID."' ORDER BY ID DESC", ARRAY_A)[0];
            //$ilrAimID = $aimID['ID'];

           /* $dams = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND aimRef = '".$aim->aimRef."' AND famType = 'DAM'");
            foreach($dams as $dam){
                $inserted = $scdb->insert('on_ilr_dam',['onIlrID' => $onIlrID, 'ilrAimID' => $ilrAimID, 'damCode' => $dam->famCode]);
            }*/
			
		} else {
			
			$updated = $scdb->query("UPDATE on_ilr_aims SET aimSeqNumber = '".$aim->aimSeq."', aimType = '".$aim->aimType."', deliveryPostcode = '".$aim->delPostcode."', startDate = '".$aim->learnStartDate."', endDate = '".$aim->learnEndDate."', fundingModel = '".$aim->fundModel."', programmeType = '".$aim->progType."', completionStatus = '".$aim->compStatus."', outcome = '".$aim->outcome."', LearnActEndDate = '".$aim->LearnActEndDate."', sof = '".$sof."', ffi = '".$ffi."', contractRef = '".$aim->ConRefNumber."' WHERE onIlrID = '".$onIlrID."' AND LearnAimRef = '".$aim->aimRef."'");
			
//			$aimID = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$onIlrID."' AND aimType = '".$aim->aimType."' ORDER BY ID DESC", ARRAY_A)[0];
//            $ilrAimID = $aimID['ID'];
			
//			$deleted = $scdb->query("DELETE FROM on_ilr_dam WHERE ilrAimID = '".$ilrAimID."' AND onIlrID = '".$onIlrID."'");
//			$dams = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND aimRef = '".$aim->aimRef."' AND famType = 'DAM'");
//            foreach($dams as $dam){
//                $inserted = $scdb->insert('on_ilr_dam',['onIlrID' => $onIlrID, 'ilrAimID' => $ilrAimID, 'damCode' => $dam->famCode]);
//            }
			
		}
		
		
		
	}

}
?>