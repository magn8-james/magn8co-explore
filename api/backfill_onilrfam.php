<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_learningDeliveryFAM GROUP BY ilrAimID");
foreach($leads as $lead){

	$aim = $scdb->get_var("SELECT LearnAimRef FROM on_ilr_aims WHERE ID = '".$lead->ilrAimID."'");
	if(!$aim){
		echo $lead->ilrAimID.' - MISSING<br>';
	} else {
		
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$aim."'");
	
	
        $fams = $scdb->get_results("SELECT * FROM on_ilr_learningDeliveryFAM WHERE ilrAimID = '".$lead->ilrAimID."'");
        foreach($fams as $fam){

            $check = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$aimID."' AND learnerID = '0' AND famType = '".$fam->famType."' AND famCode = '".$fam->famCode."'");
            if(!$check){
                $check2 = $scdb->get_var("SELECT ID FROM learner_learningDeliveryFAM WHERE aimID = '".$aimID."' AND learnerID = '".$fam->learnerID."' AND famType = '".$fam->famType."' AND famCode = '".$fam->famCode."'");
                if(!$check2){
                    $inserted = $scdb->insert('learner_learningDeliveryFAM',[
                        'learnerID' => $fam->learnerID,
                        'aimID' => $aimID,
                        'famType' => $fam->famType,
                        'famCode' => $fam->famCode,
                        'famLOC' => '2'
                    ]);
                }
            }
        }
	}
}
?>