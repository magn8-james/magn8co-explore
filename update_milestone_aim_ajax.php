<?php

header('Content-Type: application/json');
include 'load.php';



//proceed if it's a POST request and 'updateAim' is set
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateAim'])) {
	

    //collect and sanitize input data
	$onILR = isset($_POST['onILR']) ? 1 : 0;
    $aimID = $_POST['aimID'];
    $cohortID = $_POST['cohortID'];
    $learnerID = $_POST['learnerID'];
    $updateAim = $_POST['updateAim'];

    //sanitize other inputs as necessary
    $completionStatus = isset($_POST['completionStatus']) ? $_POST['completionStatus'] : '';
    $outcome = isset($_POST['outcome']) ? $_POST['outcome'] : '';
    $dateAchieved = isset($_POST['dateAcheived']) ? $_POST['dateAcheived'] : '';
    $withdrawalReason = isset($_POST['withdrawalReason']) ? $_POST['withdrawalReason'] : '';
    $dateWithdrawn = isset($_POST['dateWithdrawn']) ? $_POST['dateWithdrawn'] : '';
    $startDate = strtotime($_POST['startDate']);
    $endDate = strtotime($_POST['endDate']);

    if ($completionStatus == 1 ||  $completionStatus == 6) {
        $outcome = '';
        $dateAcheived = '';
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($completionStatus == 2) {
        $outcome = $_POST['outcome'];
        $dateAcheived = $_POST['dateAcheived'];
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($completionStatus == 3) {
        $outcome = '';
        $dateAcheived = '';
        $withdrawalReason = $_POST['withdrawalReason'];
        $dateWithdrawn = $_POST['dateWithdrawn'];
    }

    //example of updating or inserting data
    $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_milestone_results WHERE learnerID = '$learnerID' AND aimID = '$aimID' AND cohortID = '$cohortID'");
    if (!$check) {
        $inserted = $scdb->insert('cohort_aims_milestone_results', [
            'cohortID' => $cohortID,
            'aimID' => $aimID,
            'learnerID' => $learnerID,
            'compStatus' => $completionStatus,
            'outcome' => $outcome,
            'dateAcheived' => $dateAchieved,
            'withdrawalReason' => $withdrawalReason,
            'dateWithdrawn' => $dateWithdrawn,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    } else {
        $updated = $scdb->query("UPDATE cohort_aims_milestone_results SET compStatus = '$completionStatus', outcome = '$outcome', dateAcheived = '$dateAchieved', withdrawalReason = '$withdrawalReason', dateWithdrawn = '$dateWithdrawn', startDate = '$startDate', endDate = '$endDate' WHERE learnerID = '$learnerID' AND aimID = '$aimID' AND cohortID = '$cohortID'");
    }
	
	if($onILR == 1){
		$aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '".$aimID."'");
		if($completionStatus == 3){
            $LearnActEndDate = $dateWithdrawn;
        } else {
            if ($dateAcheived)
            {
                $LearnActEndDate = $dateAcheived;
            }
            else
            {
                $LearnActEndDate = '';
            }
        }
		$ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND LearnAimRef = '".$aimRef."'");
		if(!$ilrCheck){
			$as = $scdb->get_var("SELECT MAX(aimSeqNumber) FROM on_ilr_aims WHERE learnerID = '".$learnerID."'");
			$deets = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND aimType = '1'", ARRAY_A)[0];
			$nas = $as + 1;
			
			$inserted = $scdb->insert('on_ilr_aims',[
				'learnerID' => $learnerID,
				'LearnAimRef' => $aimRef,
				'aimSeqNumber' => $nas,
				'aimType' => 3,
				'deliveryPostcode' => $deets['deliveryPostcode'],
				'startDate' => date('Y-m-d',$startDate),
				'endDate' => date('Y-m-d',$endDate),
				'fundingModel' => 37,
				'programmeType' => 32,
				'ffi' => $deets['ffi'],
				'sof' => $deets['sof'],
				'completionStatus' => $completionStatus,
				'outcome' => $outcome,
				'withdrawalReason' => $withdrawalReason,
				'LearnActEndDate' => $LearnActEndDate,
				'contractRef' => $deets['contractRef']
			]);

            // Check for a gclid, if there is no gclid, do nothing, else do additional checks and add to performance_max
            $gclid = $scdb->get_var("SELECT gclID FROM lead_tracking WHERE leadID = '" . $learnerID . "';");
            if ($gclid)
            {
                $pmaxExist = $scdb->get_var("SELECT ID FROM performance_max WHERE gclid = '" . $gclid . "' AND cohortID = '" . $cohortID . "' AND conversionName = 'Milestone 2';");
                if (!$pmaxExist)
                {
                    // Retrieve the funding value from Our Aims where the courseID matches current course, start date matches Programme aim
                    $compoundTotalVal = $scdb->get_var("
                        SELECT
                            bvl.value
                        FROM course_aims AS ca
                        LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
                        LEFT JOIN cohort_aims AS chta ON (ca.aimID = chta.aimID AND chta.cohortID = '" . $cohortID . "')
                        LEFT JOIN pmax_bootcamps_value_lookup AS bvl ON oa.aimRef = bvl.aimRef
                        WHERE ca.courseID = '" . $courseID . "' AND oa.aimType = 3 AND DATE_FORMAT(chta.start_date, '%Y-%m-%d') = '" . date('Y-m-d', $startDate) . "' AND bvl.aimRef IS NOT NULL
                    ;");

                    // As this is for a Skills Bootcamp, on start of course (when aim is added to ILR), calculate 30% of total value as Milestone 2
                    $conversionValue = $compoundTotalVal * 0.3;

                    // If Skills Bootcamp course AND not on ILR, add to performance_max
                    $inserted = $scdb->insert('performance_max',
                    [
                        'gclid' => $gclid,
                        'conversionName' => 'Milestone 2',
                        'conversionTime' => date('Y-m-d h:i:s', $startDate),
                        'conversionValue' => $conversionValue,
                        'cohortID' => $cohortID
                    ]);
                }
            }
		} else {
			$updated = $scdb->query("UPDATE on_ilr_aims SET startDate = '".date('Y-m-d',$startDate)."', endDate = '".date('Y-m-d',$endDate)."', completionStatus = '".$completionStatus."', outcome = '".$outcome."', withdrawalReason = '".$withdrawalReason."', LearnActEndDate = '".$LearnActEndDate."' WHERE learnerID = '".$learnerID."' AND LearnAimRef = '".$aimRef."'");
		}
		
	} else {
		$aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '".$aimID."'");
		$ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND LearnAimRef = '".$aimRef."'");
		if($ilrCheck){
			$deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE learnerID = '".$learnerID."' AND LearnAimRef = '".$aimRef."'");
		}
	}

    //handle LDM Codes
    if (isset($_POST['ldm_' . $aimID])) {
        $ldmCodes = $_POST['ldm_' . $aimID];
        $scdb->query("DELETE FROM learner_aim_ldm_codes WHERE learnerID = '$learnerID' AND aimID = '$aimID'");
        foreach ($ldmCodes as $ldmCode) {
            if (!empty($ldmCode)) {
                $scdb->insert('learner_aim_ldm_codes', [
                    'learnerID' => $learnerID,
                    'aimID' => $aimID,
                    'ldmCode' => $ldmCode
                ]);
            }
        }
    }

    //handle DAM Codes
    if (isset($_POST['dam_' . $aimID])) {
        $damCodes = $_POST['dam_' . $aimID];
        $scdb->query("DELETE FROM learner_aim_dam_codes WHERE learnerID = '$learnerID' AND aimID = '$aimID'");
        foreach ($damCodes as $damCode) {
            if (!empty($damCode)) {
                $scdb->insert('learner_aim_dam_codes', [
                    'learnerID' => $learnerID,
                    'aimID' => $aimID,
                    'damCode' => $damCode
                ]);
            }
        }
    }

    //return a JSON response
    echo json_encode(['success' => true]);
    exit;
} else {
    //invalid request
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}
