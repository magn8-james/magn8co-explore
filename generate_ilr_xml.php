<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$ilrCnt = $scdb->get_var("SELECT COUNT(DISTINCT(ID)) FROM on_ilr");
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

$gls = $scdb->get_results("SELECT * FROM on_ilr");

foreach($gls as $gl){
	$masterCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' AND active = '1'");
	if($masterCheck >= 1){
		
        $getAims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' AND active = '1'");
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
		
		

        $learner = $simplexml->addChild('Learner');
		$learner->addChild("LearnRefNumber", $gl->picsID);
		if($gl->uln){
			$learner->addChild("ULN", $gl->uln);
		}
		if($gl->familyName){
			$learner->addChild("FamilyName", $gl->familyName);
		}
		if($gl->givenName){
			$learner->addChild("GivenNames", $gl->givenName);
		}
		if($gl->dob){
			$learner->addChild("DateOfBirth", $gl->dob);
		}
		if($gl->ethnicity){
			$learner->addChild("Ethnicity", $gl->ethnicity);
		}
		if($gl->gender){
			$learner->addChild("Sex", $gl->gender);
		}
		if($gl->lldd){
			$learner->addChild("LLDDHealthProb", $gl->lldd);
		}
		$learner->addChild("PlanLearnHours", number_format($glh,0));
		if($gl->postcodePrior){
			 $learner->addChild("PostcodePrior", $gl->postcodePrior);
		}
		if($gl->postcode){
			$learner->addChild("Postcode", $gl->postcode);
		}
		if($gl->AddLine1){
			$learner->addChild("AddLine1", $gl->AddLine1);
		}
 
		
		$padate = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' ORDER BY startDate ASC", ARRAY_A)[0];
		$sd = date('Y-m-d',strtotime($padate['startDate']."-1 week"));
		
		if($gl->priorAttainment){
			$priorAttain = $learner->addChild("PriorAttain");
            $priorAttain->addChild("PriorLevel", $gl->priorAttainment);
            $priorAttain->addChild("DateLevelApp", $sd);
		}

        

        if($gl->lldd == 1){

            $hps = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '".$gl->learnerID."'");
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
		
		$getFAMS = $scdb->get_results("SELECT * FROM on_ilr_learnerFAM WHERE ilrAimID = '".$aim->ID."' ORDER BY famType");
        foreach($getFAMS as $fam){
            $learnerFam = $learner->addChild("LearnerFAM");
            $learnerFam->addChild("LearnFAMType", $fam->famType);
            $learnerFam->addChild("LearnFAMCode", $fam->famCode);
        }

        $aimCheck = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' ORDER BY startDate ASC", ARRAY_A)[0];
        $empInit = $aimCheck['startDate'];
        $empStart = date('Y-m-d',strtotime($empInit."-1 week"));
		if($gl->employmentStatus){
			$les = $learner->addChild("LearnerEmploymentStatus");
            $les->addChild("EmpStat", $gl->employmentStatus);
            $les->addChild("DateEmpStatApp", $empStart);
		}

        if($gl->employmentStatus == 10){
			if($gl->lengthEmployment >= 1){
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "LOE");
                $esm->addChild("ESMCode", $gl->lengthEmployment);
			}

            if($gl->employmentIntensityIndicator >= 1){
				if($gl->employmentIntensityIndicator == 1 || $gl->employmentIntensityIndicator == 3){ $eii = 6; }
				elseif($gl->employmentIntensityIndicator == 2){ $eii = 5; }
				elseif($gl->employmentIntensityIndicator == 4){ $eii = 7; }
				else { $eii = $gl->employmentIntensityIndicator; }
				$esm = $les->addChild("EmploymentStatusMonitoring");
            	$esm->addChild("ESMType", "EII");
            	$esm->addChild("ESMCode", $eii);
			}
  

        } elseif($gl->employmentStatus == 11 || $gl->employmentStatus == 12){
			
			if($gl->lengthUnemployment >= 1){
                $esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "LOU");
                $esm->addChild("ESMCode", $gl->lengthUnemployment);
			}

            if($gl->benefitsStatusIndicator >= 1){
				if($gl->benefitsStatusIndicator == 2 || $gl->benefitsStatusIndicator == 3){
					$bsi = 4;
				} else {
					$bsi = $gl->benefitsStatusIndicator;
				}
				$esm = $les->addChild("EmploymentStatusMonitoring");
                $esm->addChild("ESMType", "BSI");
                $esm->addChild("ESMCode", $bsi);
			}
        }

        $aims = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$gl->ID."' AND active = '1' ORDER BY aimType ASC");
		$as = 1;
        foreach($aims as $aim){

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
            	$lad->addChild("LSDPostcode", $gl->postcode);
			}
			
			if($aim->fundingModel == 37 && $aim->programmeType == 32){
				$lad->addChild("ConRefNumber", $aim->contractRef);
			}
			
			if($aim->OtherFundAdj >= 1){
				$lad->addChild("OtherFundAdj", $aim->OtherFundAdj);
			}
			if($aim->completionStatus){
				$lad->addChild("CompStatus", $aim->completionStatus);
			}
            
            if($aim->LearnActEndDate >= '2021-01-01'){
                $lad->addChild("LearnActEndDate", $aim->LearnActEndDate);
            }
            if($aim->completionStatus == 2){
                $lad->addChild("Outcome", $aim->outcome);
				if($aim->aimType == 1 && $aim->AchDate >= '2021-01-01'){
					$lad->addChild("AchDate", $aim->AchDate);
				}
            } elseif($aim->completionStatus == 3){				
                $lad->addChild("WithdrawReason", $aim->withdrawalReason);
				$lad->addChild("Outcome", $aim->outcome);
            }
            
			
			$getFAMS = $scdb->get_results("SELECT * FROM on_ilr_learningDeliveryFAM WHERE ilrAimID = '".$aim->ID."' ORDER BY famType");
			foreach($getFAMS as $fam){
                $learnerFam = $lad->addChild("LearningDeliveryFAM");
                $learnerFam->addChild("LearnDelFAMType", $fam->famType);
                $learnerFam->addChild("LearnDelFAMCode", $fam->famCode);
            }
			
			if($aim->ffi != 0){
				$learnerFam = $lad->addChild("LearningDeliveryFAM");
                $learnerFam->addChild("LearnDelFAMType", "FFI");
                $learnerFam->addChild("LearnDelFAMCode", $aim->ffi);
			}
			
//			$getSOF = $scdb->get_results("SELECT * FROM funders WHERE ID = '".$aim->sof."'", ARRAY_A)[0];
//			$sof = $getSOF['sofCode'];
			
            $learnerFam = $lad->addChild("LearningDeliveryFAM");
            $learnerFam->addChild("LearnDelFAMType", "SOF");
            $learnerFam->addChild("LearnDelFAMCode", $aim->sof);
			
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