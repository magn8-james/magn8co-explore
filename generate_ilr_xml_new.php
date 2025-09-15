<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$ilrCnt = $scdb->get_var("SELECT COUNT(DISTINCT(learnerID)) FROM on_ilr_aims");
$ilrAimCnt = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE active = '1'");

//var_dump($ilrCnt, $ilrAimCnt);

$prevExport = $scdb->get_results("SELECT * FROM ilr_exports ORDER BY ID DESC", ARRAY_A)[0];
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
$source->addChild("UKPRN", "10045231");
$source->addChild("SoftwareSupplier", "Magn8");
$source->addChild("SoftwarePackage", "Magn8 LMS");
$source->addChild("Release", "v1.0");
$source->addChild("SerialNo", "01");
$source->addChild("DateTime", date('Y-m-d\TH:i:s'));

$learningProvider = $simplexml->addChild('LearningProvider');
$learningProvider->addChild("UKPRN", "10045231");

$lids = $scdb->get_results("SELECT DISTINCT(learnerID) FROM on_ilr_aims WHERE active = '1'");
foreach($lids as $lid){
	$learnerID = $lid->learnerID;
	$masterCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND active = '1'");
	if($masterCheck >= 1){
		
        $getAims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND active = '1'");
        $aim_array = array();
        foreach($getAims as $ga){
            $aim_array[] = $ga->LearnAimRef;
        }
        $aim_array = "'".implode("','",$aim_array)."'";
		if($aim_array){
			$glh = $scdb->get_var("SELECT SUM(glh) FROM our_aims WHERE aimRef IN (".$aim_array.")");
            if(!$glh || $glh == 0){
                $glh = 60;
            }
		} else {
			$glh = 60;
		}
		$cont = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
		$lead = $scdb->get_results("SELECT * FROM leads WHERE ID = '".$learnerID."'", ARRAY_A)[0];
		if($lead['picsID'] != ''){ $picsID = $lead['picsID']; } else { $picsID = $cont['ID']; }
		
		
		$ethnicity = $scdb->get_var("SELECT ethnicity FROM onboarding_equal_opportunities WHERE leadID = '".$learnerID."'");
		$lldd = $scdb->get_var("SELECT lldd FROM onboarding_lldd_health WHERE leadID = '".$learnerID."'");
		$ehc = $scdb->get_var("SELECT ehcp FROM onboarding_lldd_health WHERE leadID = '".$learnerID."'");
		$postcode = $scdb->get_var("SELECT postcode FROM onboarding_address WHERE leadID = '".$learnerID."'");
		$addLine1 = $scdb->get_var("SELECT line1 FROM onboarding_address WHERE leadID = '".$learnerID."'");
		$priorAttainment = $scdb->get_var("SELECT maxLevel FROM onboarding_prior_attainments WHERE leadID = '".$learnerID."'");
		$empStatus = $scdb->get_var("SELECT employmentCode FROM onboarding_employment WHERE leadID = '".$learnerID."'");
		$unemp = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
		$emp = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '".$learnerID."'", ARRAY_A)[0];
		
        $learner = $simplexml->addChild('Learner');
		$learner->addChild("LearnRefNumber", $picsID);
		if($cont['ulNumber']){
			$learner->addChild("ULN", $cont['ulNumber']);
		}
		if($cont['lastName']){
			$learner->addChild("FamilyName", $cont['lastName']);
		}
		if($cont['firstName']){
			$learner->addChild("GivenNames", $cont['firstName']);
		}
		if($cont['dob']){
			$learner->addChild("DateOfBirth", $cont['dob']);
		}
		if($ethnicity){
			$learner->addChild("Ethnicity", $ethnicity);
		}
		if($cont['gender']){
			$learner->addChild("Sex", $cont['gender']);
		}
		if($lldd){
			$learner->addChild("LLDDHealthProb", $lldd);
		}
		$learner->addChild("PlanLearnHours", number_format($glh,0));
		if($postcode){
			 $learner->addChild("PostcodePrior", $postcode);
		}
		if($postcode){
			$learner->addChild("Postcode", $postcode);
		}
		if($addLine1){
			$learner->addChild("AddLine1", $addLine1);
		}
 
		
		$padate = $scdb->get_var("SELECT MIN(startDate) FROM on_ilr_aims WHERE learnerID = '".$learnerID."'");
		$sd = date('Y-m-d',strtotime($padate."-1 week"));
		
		if($priorAttainment){
			$priorAttain = $learner->addChild("PriorAttain");
            $priorAttain->addChild("PriorLevel", $priorAttainment);
            $priorAttain->addChild("DateLevelApp", $sd);
		}

        

        if($lldd == 1){

            $hps = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '".$learnerID."'");
            foreach($hps as $hp){
				if($hp->healthProblemID){
					$lldd = $learner->addChild('LLDDandHealthProblem');
                    $lldd->addChild("LLDDCat", $hp->healthProblemID);
                    if($hp->isPrimary == 1){
                        $lldd->addChild("PrimaryLLDD", 1);
                    }
				}  
            }
        }
		
        if($ehc == 'Yes'){
            $learnerFam = $learner->addChild("LearnerFAM");
            $learnerFam->addChild("LearnFAMType", 'EHC');
            $learnerFam->addChild("LearnFAMCode", 1);
        }

        $aimCheck = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '".$learnerID."' ORDER BY startDate ASC", ARRAY_A)[0];
        $empInit = $aimCheck['startDate'];
        $empStart = date('Y-m-d',strtotime($empInit."-1 week"));
		if($empStatus){
			$les = $learner->addChild("LearnerEmploymentStatus");
            $les->addChild("EmpStat", $empStatus);
            $les->addChild("DateEmpStatApp", $empStart);
		}

        if($empStatus == 10){
			if($emp['employmentLength'] >= 1){
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "LOE");
                $esm->addChild("ESMCode", $emp['employmentLength']);
			}

            if($emp['hoursWorked'] >= 1){
				if($emp['hoursWorked'] == 1 || $emp['hoursWorked'] == 3){ $eii = 6; }
				elseif($emp['hoursWorked'] == 2){ $eii = 5; }
				elseif($emp['hoursWorked'] == 4){ $eii = 7; }
				else { $eii = $emp['hoursWorked']; }
				$esm = $les->addChild("EmploymentStatusMonitoring");
            	$esm->addChild("ESMType", "EII");
            	$esm->addChild("ESMCode", $eii);
			} else {
				$esm = $les->addChild("EmploymentStatusMonitoring");
            	$esm->addChild("ESMType", "EII");
            	$esm->addChild("ESMCode", 6);
			}
  

        } elseif($empStatus == 11 || $empStatus == 12){
			
			if($unemp['unemploymentLength'] >= 1){
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "LOU");
                $esm->addChild("ESMCode", $unemp['unemploymentLength']);
			}

            if($unemp['benefits'] >= 1){
				if($unemp['benefits'] == 2 || $unemp['benefits'] == 3){
					$bsi = 4;
				} else {
					$bsi = $unemp['benefits'];
				}
				$esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "BSI");
                $esm->addChild("ESMCode", $bsi);
			}
        }

        $aims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND active = '1' ORDER BY aimType ASC");
		$as = 1;
        foreach($aims as $aim){
			$aid = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$aim->LearnAimRef."'");
			
            $lad = $learner->addChild('LearningDelivery');	
			if($aim->LearnAimRef){
				$lad->addChild("LearnAimRef", $aim->LearnAimRef);
			}
            if($aim->aimType){
				$lad->addChild("AimType", $aim->aimType);
			}
			$lad->addChild("AimSeqNumber", $as);
            if($aim->startDate){
				$lad->addChild("LearnStartDate", $aim->startDate);
			}
            if($aim->endDate){
				$lad->addChild("LearnPlanEndDate", $aim->endDate);
			}
            if($aim->fundingModel){
				$lad->addChild("FundModel", $aim->fundingModel);
			}
          
			if($aim->fundingModel == 37 && $aim->programmeType == 32){
				$lad->addChild("ProgType", $aim->programmeType);
			}
			if($aim->deliveryPostcode){
				$lad->addChild("DelLocPostCode", $aim->deliveryPostcode);
			}
            
			if($aim->fundingModel != 37 && $aim->programmeType != 32){
            	$lad->addChild("LSDPostcode", $postcode);
			}
			
			if($aim->fundingModel == 37 && $aim->programmeType == 32){
				$lad->addChild("ConRefNumber", $aim->contractRef);
			}
			
			if($aim->OtherFundAdj >= 1){
				$lad->addChild("OtherFundAdj", $aim->OtherFundAdj);
			}
			if($aim->fundAdj){
				$lad->addChild("PriorLearnFundAdj", $aim->fundAdj);
			}
			if($aim->completionStatus){
				$lad->addChild("CompStatus", $aim->completionStatus);
			}
            
            if($aim->LearnActEndDate >= '2021-01-01'){
                $lad->addChild("LearnActEndDate", $aim->LearnActEndDate);
            }
            if($aim->completionStatus == 2){
                if($aim->outcome >= 1 && $aim->outcome != 9){
					$lad->addChild("Outcome", $aim->outcome);
				}
				if($aim->aimType == 1 && $aim->outcome != 8 && $aim->AchDate >= '2021-01-01'){
					$lad->addChild("AchDate", $aim->AchDate);
				}
            } elseif($aim->completionStatus == 3){				
                $lad->addChild("WithdrawReason", $aim->withdrawalReason);
				$lad->addChild("Outcome", 3);
            }
            
			
			$getFAMS = $scdb->get_results("SELECT * FROM learner_learningDeliveryFAM WHERE aimID = '".$aid."' AND (learnerID = '".$learnerID."' OR learnerID = '0') ORDER BY famType");
			foreach($getFAMS as $fam){
				if($fam->famCode){
                    $learnerFam = $lad->addChild("LearningDeliveryFAM");
                    $learnerFam->addChild("LearnDelFAMType", $fam->famType);
                    $learnerFam->addChild("LearnDelFAMCode", $fam->famCode);
				}
            }
			

			
			
			
			if($aim->ffi != 0){
				$learnerFam = $lad->addChild("LearningDeliveryFAM");
                $learnerFam->addChild("LearnDelFAMType", "FFI");
                $learnerFam->addChild("LearnDelFAMCode", $aim->ffi);
			}
			
			
			
//			$getSOF = $scdb->get_results("SELECT * FROM funders WHERE ID = '".$aim->sof."'", ARRAY_A)[0];
//			$sof = $getSOF['sofCode'];
			if($aim->fundingModel == 37 && $aim->programmeType == 32){
				$learnerFam = $lad->addChild("LearningDeliveryFAM");
                $learnerFam->addChild("LearnDelFAMType", "SOF");
                $learnerFam->addChild("LearnDelFAMCode", 105);
			} else {
				$learnerFam = $lad->addChild("LearningDeliveryFAM");
                $learnerFam->addChild("LearnDelFAMType", "SOF");
                $learnerFam->addChild("LearnDelFAMCode", $aim->sof);
			}
           
			
			if($aim->apmA != ''){
                $learnerFam = $lad->addChild("ProviderSpecDeliveryMonitoring");
                $learnerFam->addChild("ProvSpecDelMonOccur", 'A');
                $learnerFam->addChild("ProvSpecDelMon", $aim->apmA);
            }
			if($aim->apmB != ''){
                $learnerFam = $lad->addChild("ProviderSpecDeliveryMonitoring");
                $learnerFam->addChild("ProvSpecDelMonOccur", 'B');
                $learnerFam->addChild("ProvSpecDelMon", $aim->apmB);
            }
			if($aim->apmC != ''){
                $learnerFam = $lad->addChild("ProviderSpecDeliveryMonitoring");
                $learnerFam->addChild("ProvSpecDelMonOccur", 'C');
                $learnerFam->addChild("ProvSpecDelMon", $aim->apmC);
            }
			if($aim->apmD != ''){
                $learnerFam = $lad->addChild("ProviderSpecDeliveryMonitoring");
                $learnerFam->addChild("ProvSpecDelMonOccur", 'D');
                $learnerFam->addChild("ProvSpecDelMon", $aim->apmD);
            }
			
			$as++;

        }
	
	}	
	
}


$rundate = date('Ymd-His');
$disDate = date('Y-m-d H:i:s',strtotime($rundate));

file_put_contents('ILR_Downloads/ilr-10045231-2425-'.$rundate.'-01.xml', $simplexml->asXML());
//var_dump($ilrCnt, $newLearners, $ilrAimCnt);
$inserted = $scdb->insert('ilr_exports',['learners' => $ilrCnt, 'newLearners' => $newLearners, 'totalAims' => $ilrAimCnt, 'dateGenerated' => date('Y-m-d H:i:s'), 'documentLink' => "ilr-10045231-2425-$rundate-01.xml", 'userID' => $auid]);
header('Location: ilr-downloads.php');

?>