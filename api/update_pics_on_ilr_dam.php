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
	

	if($lead->AimFamDam1 != ''){
		$inserted = $scdb->insert('on_ilr_dam',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'damCode' => $lead->AimFamDam1
		]);
		$inserted = $scdb->insert('learner_aim_dam_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'damCode' => $lead->AimFamDam1
		]);
	}
	if($lead->AimFamDam2 != ''){
		$inserted = $scdb->insert('on_ilr_dam',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'damCode' => $lead->AimFamDam2
		]);
		$inserted = $scdb->insert('learner_aim_dam_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'damCode' => $lead->AimFamDam2
		]);
	}
	if($lead->AimFamDam3 != ''){
		$inserted = $scdb->insert('on_ilr_dam',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'damCode' => $lead->AimFamDam3
		]);
		$inserted = $scdb->insert('learner_aim_dam_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'damCode' => $lead->AimFamDam3
		]);
	}
	if($lead->AimFamDam4 != ''){
		$inserted = $scdb->insert('on_ilr_dam',[
			'onIlrID' => $lead->onIlrID,
			'ilrAimID' => $lead->ilrAimID,
			'damCode' => $lead->AimFamDam4
		]);
		$inserted = $scdb->insert('learner_aim_dam_codes',[
			'learnerID' => $lead->leadID,
			'aimID' => $aimID,
			'damCode' => $lead->AimFamDam4
		]);
	}

}



echo "DONE";
end;
?>