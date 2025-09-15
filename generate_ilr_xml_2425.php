<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$ilrCnt = $scdb->get_var("SELECT COUNT(DISTINCT(aim.onIlrID)) FROM on_ilr AS ilr, on_ilr_aims AS aim WHERE ilr.ID = aim.onIlrID AND aim.fundYear = '2425'");
$ilrAimCnt = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE fundYear = '2425'");

$prevExport = $scdb->get_results("SELECT * FROM ilr_exports WHERE fundYear = '2425' ORDER BY ID DESC", ARRAY_A)[0];
if($prevExport){
	$newLearners = $ilrCnt - $prevExport['learners'];
} else {
	$newLearners = $ilrCnt;
}

$simplexml= new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><Message xmlns:xs="http://www.w3.org/2001/XMLSchema" xmlns="ESFA/ILR/2024-25" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" />');

$header= $simplexml->addChild('Header');
$CollectionDetails = $header->addChild("CollectionDetails");
$CollectionDetails->addChild("Collection", 'ILR');
$CollectionDetails->addChild("Year", "2425");
$CollectionDetails->addChild("FilePreparationDate", date('Y-m-d'));

$source = $header->addChild("Source");
$source->addChild("ProtectiveMarking", "OFFICIAL-SENSITIVE-Personal");
$source->addChild("UKPRN", "10092056");
$source->addChild("SoftwareSupplier", "Magn8");
$source->addChild("SoftwarePackage", "Magn8 LMS");
$source->addChild("Release", "v1.0");
$source->addChild("SerialNo", "01");
$source->addChild("DateTime", date('Y-m-d\TH:i:s'));

$learningProvider = $simplexml->addChild('LearningProvider');
$learningProvider->addChild("UKPRN", "10092056");

$gls = $scdb->get_results("SELECT * FROM on_ilr");
foreach($gls as $gl){
	
	$ilrs = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE LearnAimRef = 'ZPROG001' AND completionStatus = '1' AND active = '1' AND startDate >= '2024-03-05'");
    $ilr_array = array();
    foreach($ilrs as $ilr){
        $ilr_array[] = $ilr->ID;
    }
    $ilr_array = "'".implode("','",$ilr_array)."'";
	
	$masterCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE onIlrID IN (".$ilr_array.") OR startDate >= '2024-08-01' OR LearnActEndDate >= '2024-08-01' OR AchDate >= '2024-08-01' AND active = '1'");
	if($masterCheck >= 1){
		
		
	
        $getAims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID IN (".$ilr_array.") OR startDate >= '2024-08-01' OR LearnActEndDate >= '2024-08-01' OR AchDate >= '2024-08-01' AND active = '1'");
        $aim_array = array();
        foreach($getAims as $ga){
            $aim_array[] = $ga->LearnAimRef;
        }
        $aim_array = "'".implode("','",$aim_array)."'";

        $glh = $scdb->get_var("SELECT SUM(glh) FROM our_aims WHERE aimRef IN (".$aim_array.")");
		$lid = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '".$gl->learnerID."'", ARRAY_A)[0];
		$cus = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '".$gl->learnerID."'", ARRAY_A)[0];

        $learner = $simplexml->addChild('Learner');
        $learner->addChild("LearnRefNumber", $gl->learnerID);
        $learner->addChild("ULN", $gl->uln);
        $learner->addChild("FamilyName", $gl->familyName);
        $learner->addChild("GivenNames", $gl->givenName);
        $learner->addChild("DateOfBirth", $gl->dob);
        $learner->addChild("Ethnicity", $gl->ethnicity);
        $learner->addChild("Sex", $gl->gender);
        $learner->addChild("LLDDHealthProb", $gl->lldd);
		if($cus['niNumber'] != ''){
			$learner->addChild("NINumber", $cus['niNumber']);
		}
        $learner->addChild("PlanLearnHours", $glh);
        $learner->addChild("PostcodePrior", $gl->postcodePrior);
        $learner->addChild("Postcode", $gl->postcode);
        $learner->addChild("AddLine1", $gl->AddLine1);
		if($lid['line2'] != ''){
			$learner->addChild("AddLine2", $lid['line2']);
		}
		if($lid['line3'] != ''){
			$learner->addChild("AddLine3", $lid['line3']);
		}
		if($cus['mobileTel'] != ''){
			$learner->addChild("TelNo", $cus['mobileTel']);
		}
		if($cus['email'] != ''){
			$learner->addChild("Email", $cus['email']);
		}

        $priorAttain = $learner->addChild("PriorAttain");
        $priorAttain->addChild("PriorLevel", $gl->priorAttainment);
        $priorAttain->addChild("DateLevelApp", '2023-05-20');

        if($gl->lldd == 1){
            $hps = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '".$gl->learnerID."'");
            foreach($hps as $hp){
                $lldd = $learner->addChild('LLDDandHealthProblem');
                $lldd->addChild("LLDDCat", $hp->healthProblemID);
                if($hp->isPrimary == 1){
                    $lldd->addChild("PrimaryLLDD", 1);
                }
            }

        }

        $aimCheck = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' ORDER BY startDate ASC", ARRAY_A)[0];
        $empInit = $aimCheck['startDate'];
        $empStart = date('Y-m-d',strtotime($empInit."-1 week"));
        $les = $learner->addChild("LearnerEmploymentStatus");
        $les->addChild("EmpStat", $gl->employmentStatus);
        $les->addChild("DateEmpStatApp", $empStart);



        if($gl->employmentStatus == 10)
        {
			if($gl->employmentIntensityIndicator >= 1){
				if($gl->employmentIntensityIndicator == 1 || $gl->employmentIntensityIndicator == 3){ $eii = 6; }
				elseif($gl->employmentIntensityIndicator == 2){ $eii = 5; }
				elseif($gl->employmentIntensityIndicator == 4){ $eii = 7; }
				else { $eii = $gl->employmentIntensityIndicator; }
				$esm = $les->addChild("EmploymentStatusMonitoring");
            	$esm->addChild("ESMType", "EII");
            	$esm->addChild("ESMCode", $eii);
			}
			
			if($gl->lengthEmployment >= 1){
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "LOE");
                $esm->addChild("ESMCode", $gl->lengthEmployment);
			}
            

            if ($gl->selfEmploymentIndicator == 1)
            {
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "SEI");
                $esm->addChild("ESMCode", 1);
            }

            if ($gl->smallMediumIndicator == 2)
            {
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "OET");
                $esm->addChild("ESMCode", 2);
            }

        } elseif($gl->employmentStatus == 11 || $gl->employmentStatus == 12){

            $esm = $les->addChild("EmploymentStatusMonitoring");
            $esm->addChild("ESMType", "LOU");
            $esm->addChild("ESMCode", $gl->lengthUnemployment);
			if($gl->benefitsStatusIndicator >= 1){
				if($gl->benefitsStatusIndicator == 2 || $gl->benefitsStatusIndicator == 3){
					$bsi = 5;
				} else {
					$bsi = $gl->benefitsStatusIndicator;
				}
				$esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "BSI");
                $esm->addChild("ESMCode", $bsi);
			}
        }

        $aims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' AND active = '1' ORDER BY aimSeqNumber ASC");
		$i = 1;
        foreach($aims as $aim){

            $lad = $learner->addChild('LearningDelivery');	
            $lad->addChild("LearnAimRef", $aim->LearnAimRef);
            $lad->addChild("AimType", $aim->aimType);
            $lad->addChild("AimSeqNumber", $i);
            $lad->addChild("LearnStartDate", $aim->startDate);
            $lad->addChild("LearnPlanEndDate", $aim->endDate);
            $lad->addChild("FundModel", $aim->fundingModel);
			if($aim->aimType == 1 && $aim->LearnActEndDate <= '2021-01-01'){
				$lad->addChild("PHours", 70);
            }
            if($aim->aimType == 3){
				$lad->addChild("PHours", 70);
            }
			$lad->addChild("ProgType", $aim->programmeType);
            $lad->addChild("DelLocPostCode", $aim->deliveryPostcode);
			if($aim->contractRef != ''){
				$lad->addChild("ConRefNumber", $aim->contractRef);
			}
            $lad->addChild("CompStatus", $aim->completionStatus);
            if($aim->LearnActEndDate >= '2021-01-01'){
                $lad->addChild("LearnActEndDate", $aim->LearnActEndDate);
            }
            if($aim->completionStatus == 2){
                $lad->addChild("Outcome", $aim->outcome);
				
				if($aim->aimType == 1 && $aim->outcome == 1 && $aim->AchDate >= '2021-01-01'){
					$lad->addChild("AchDate", $aim->AchDate);
				}
            } elseif($aim->completionStatus == 3){
                $lad->addChild("WithdrawReason", $aim->withdrawalReason);
				$lad->addChild("Outcome", 3);
            }
            $learnerFam = $lad->addChild("LearningDeliveryFAM");
            $learnerFam->addChild("LearnDelFAMType", "FFI");
            $learnerFam->addChild("LearnDelFAMCode", $aim->ffi);

            $learnerFam = $lad->addChild("LearningDeliveryFAM");
            $learnerFam->addChild("LearnDelFAMType", "SOF");
            $learnerFam->addChild("LearnDelFAMCode", $aim->sof);

			$i++;
        }
	
	}	
	
}

//$dests = $scdb->get_results("SELECT * FROM destination GROUP BY learnerID");
//foreach($dests as $dest){
//	$ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr WHERE learnerID = '".$dest->learnerID."'");
//	if($ilrCheck){
//        $ldp = $simplexml->addChild('LearnerDestinationandProgression');
//        $uln = $scdb->get_results("SELECT * FROM on_ilr WHERE learnerID = '".$dest->learnerID."'", ARRAY_A)[0];
//        $ldp->addChild("LearnRefNumber", $dest->learnerID);
//        $ldp->addChild("ULN", $uln['uln']);
//		
//		$ads = $scdb->get_results("SELECT * FROM destination WHERE learnerID = '".$dest->learnerID."'");
//		foreach($ads as $ad){
//			$dpo = $ldp->addChild('DPOutcome');
//            $dpo->addChild("OutType", $ad->OutType);
//            $dpo->addChild("OutCode", $ad->OutCode);
//            $dpo->addChild("OutStartDate", $ad->OutStartDate);
//            $dpo->addChild("OutCollDate", $ad->OutCollDate);
//		}
//	}
//}

$rundate = date('Ymd-His');
$disDate = date('Y-m-d H:i:s',strtotime($rundate));

file_put_contents('ILR_Downloads/ilr-10092056-2425-'.$rundate.'-01.xml', $simplexml->asXML());
//var_dump($ilrCnt, $newLearners, $ilrAimCnt);
$inserted = $scdb->insert('ilr_exports',['learners' => $ilrCnt, 'newLearners' => $newLearners, 'totalAims' => $ilrAimCnt, 'fundYear' => '2425', 'dateGenerated' => date('Y-m-d H:i:s'), 'documentLink' => "ilr-10092056-2425-$rundate-01.xml", 'userID' => $auid]);
header('Location: ilr-downloads.php');

?>