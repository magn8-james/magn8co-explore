<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = $lead->learnerID;
	$sofCheck = $scdb->get_var("SELECT famCode FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND famType = 'SOF'");
	if(!$sofCheck) { $sof = 0; } else { $sof = $sofCheck; }
	$ffiCheck = $scdb->get_var("SELECT famCode FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND famType = 'FFI'");
	if(!$ffiCheck) { $ffi = 0; } else { $ffi = $ffiCheck; }
	$aims = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$leadID."' AND aimType != '' GROUP BY aimRef");
	foreach($aims as $aim){
		$inserted = $scdb->insert('on_ilr_aims',[
			'onIlrID' => $lead->ID,
			'LearnAimRef' => $aim->aimRef,
			'aimSeqNumber' => $aim->aimSeq,
			'aimType' => $aim->aimType,
			'deliveryPostcode' => $aim->delPostcode,
			'startDate' => $aim->learnStartDate,
			'endDate' => $aim->learnEndDate,
			'fundingModel' => $aim->fundModel,
			'programmeType' => $aim->progType,
			'ffi' => $ffi,
			'sof' => $sof,
			'completionStatus' => $aim->compStatus,
			'outcome' => $aim->outcome,
			'withdrawalReason' => $aim->withDraw,
			'AchDate' => $aim->achDate,
			'LearnActEndDate' => $aim->LearnActEndDate,
			'contractRef' => $aim->conRefNumber,
			'apmA' => $aim->psdm,
			'active' => 1
		]);
		$ilrAimID = $scdb->get_var("SELECT ID FROM on_ilr_aims WHERE onIlrID = '".$lead->ID."' AND LearnAimRef = '".$aim->aimRef."' ORDER BY ID DESC");
		
		$dams = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND aimRef = '".$aim->aimRef."' AND famType = 'DAM'");
		if($dams){
			foreach($dams as $dam){
				$inserted = $scdb->insert('on_ilr_dam',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'damCode' => $dam->famCode
                ]);

                $inserted = $scdb->insert('on_ilr_fam',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'famType' => 'DAM',
                    'famCode' => $dam->famCode
                ]);	
			}
		}
		
		$ldms = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND aimRef = '".$aim->aimRef."' AND famType = 'LDM'");
		if($ldms){
			foreach($ldms as $ldm){
				$inserted = $scdb->insert('on_ilr_ldm',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'ldmCode' => $ldm->famCode
                ]);

                $inserted = $scdb->insert('on_ilr_fam',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'famType' => 'LDM',
                    'famCode' => $ldm->famCode
                ]);	
			}	
		}
		
		$ress = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND aimRef = '".$aim->aimRef."' AND famType = 'RES'");
		if($ress){		
			foreach($ress as $res){
				$inserted = $scdb->insert('on_ilr_fam',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'famType' => 'RES',
                    'famCode' => $res->famCode
                ]);
			}
		}
		$efts = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND aimRef = '".$aim->aimRef."' AND extraFamType = 'EHC'");
		if($efts){		
			foreach($efts as $eft){
				$inserted = $scdb->insert('on_ilr_fam',[
                    'onIlrID' => $lead->ID,
                    'ilrAimID' => $ilrAimID,
                    'famType' => 'EHC',
                    'famCode' => $eft->famCode
                ]);
			}
		}
	}
}
?>