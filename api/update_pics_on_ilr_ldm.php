<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM PICSFull20241008");
foreach($leads as $lead){
	
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->AimRef."'");
	if(!$aimID){
		$inserted = $scdb->insert('our_aims',[
			'aimRef' => $lead->AimRef,
			'aimName' => $lead->AimTitle
		]);
		$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->AimRef."'");
	}
	

	if($lead->AimFamLDM1 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM1
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM1
		]);
	}
	if($lead->AimFamLDM2 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM2
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM2
		]);
	}
	if($lead->AimFamLDM3 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM3
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM3
		]);
	}
	if($lead->AimFamLDM4 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM4
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM4
		]);
	}
	if($lead->AimFamLDM5 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM5
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM5
		]);
	}
	if($lead->AimFamLDM6 != ''){
		$inserted = $scdb->insert('on_ilr_ldm',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'ldmCode' => $lead->AimFamLDM6
		]);
		$inserted = $scdb->insert('learner_aim_ldm_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'ldmCode' => $lead->AimFamLDM6
		]);
	}

}



echo "DONE";
end;
?>