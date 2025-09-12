<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510");
foreach($leads as $lead){
	
	$check = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE onIlrID = '".$lead->onIlrID."' AND LearnAimRef = '".$lead->AimReference."'");
	if($check){
		$deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE onIlrID = '".$lead->onIlrID."' AND LearnAimRef = '".$lead->AimReference."'");
	}

	
	$lsn = $scdb->get_var("SELECT aimSeqNumber FROM on_ilr_aims WHERE onIlrID = '".$lead->onIlrID."' ORDER BY ID DESC");
	if(!$lsn){ $asn = 1; } else { $asn = $lsn + 1; }
	
    $inserted = $scdb->insert('on_ilr_aims',[
        'onIlrID' => $lead->onIlrID,
		'learnerID' => $lead->leadID,
        'LearnAimRef' => $lead->AimReference,
        'aimSeqNumber' => $asn,
		'aimType' => $lead->AimType,
        'deliveryPostcode' => $lead->AimDelLocPostCode,
        'startDate' => $lead->AimStart,
        'endDate' => $lead->AimPlannedEnd,
        'fundingModel' => $lead->AimFundModel,
        'programmeType' => $lead->AimProgType,
        'ffi' => $lead->AimFAMFFI,
        'sof' => $lead->AimFAMSOF,
        'completionStatus' => $lead->AimComplStatus,
        'outcome' => $lead->AimOutcome,
        'withdrawalReason' => $lead->AimWithdrawReason,
		'AchDate' => $lead->AimAch,
		'LearnActEndDate' => $lead->AimEnd,
//		'contractRef' => $lead->AimContractRef,
		'apmA' => $lead->AimProvMonitA
    ]);
    $ilrAimID = $scdb->get_var("SELECT ID FROM on_ilr_aims WHERE onIlrID = '".$lead->onIlrID."' AND LearnAimRef = '".$lead->AimReference."'");

	
	//UPDATE THE UPDATED FLAG 
	$updated = $scdb->query("UPDATE magn8fulldataexport2510 SET ilrAimID = '".$ilrAimID."' WHERE ID = '".$lead->ID."'");

}



echo "DONE";
end;
?>