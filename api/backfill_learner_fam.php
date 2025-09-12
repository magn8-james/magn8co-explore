<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
//$leads = $scdb->get_results("SELECT * FROM on_ilr_learningDeliveryFAM");
$leads = $scdb->get_results("SELECT * FROM learner_aim_ldm_codes WHERE ldmCode != ''");
foreach($leads as $lead){
	$check = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$lead->aimID."' AND learnerID = '0' AND famType = 'LDM' AND famCode = '".$lead->ldmCode."'");
    if(!$check){
        $check2 = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$lead->aimID."' AND learnerID = '".$lead->learnerID."' AND famType = 'LDM' AND famCode = '".$lead->ldmCode."'");
        if(!$check2){
            $inserted = $scdb->insert('learner_learningDeliveryFAM',[
                'learnerID' => $lead->learnerID,
                'aimID' => $lead->aimID,
                'famType' => 'LDM',
                'famCode' => $lead->ldmCode,
                'famLOC' => '2'
            ]);
        }
    }
//	$learnerID = $scdb->get_var("SELECT learnerID FROM on_ilr WHERE ID = '".$lead->onIlrID."'");
//    $updated = $scdb->query("UPDATE on_ilr_learningDeliveryFAM SET learnerID = '".$learnerID."' WHERE ID = '".$lead->ID."'");
}
$leads = $scdb->get_results("SELECT * FROM learner_aim_dam_codes WHERE damCode != ''");
foreach($leads as $lead){
	$check = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$lead->aimID."' AND learnerID = '0' AND famType = 'DAM' AND famCode = '".$lead->damCode."'");
    if(!$check){
        $check2 = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$lead->aimID."' AND learnerID = '".$lead->learnerID."' AND famType = 'DAM' AND famCode = '".$lead->damCode."'");
        if(!$check2){
            $inserted = $scdb->insert('learner_learningDeliveryFAM',[
                'learnerID' => $lead->learnerID,
                'aimID' => $lead->aimID,
                'famType' => 'DAM',
                'famCode' => $lead->damCode,
                'famLOC' => '2'
            ]);
        }
    }
//	$learnerID = $scdb->get_var("SELECT learnerID FROM on_ilr WHERE ID = '".$lead->onIlrID."'");
//    $updated = $scdb->query("UPDATE on_ilr_learningDeliveryFAM SET learnerID = '".$learnerID."' WHERE ID = '".$lead->ID."'");
}
?>