<?php

header('Content-Type: application/json');
include 'load.php';

function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/learner_training_lc.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}



//proceed if it's a POST request and 'updateAim' is set
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateAim'])) {


    //collect and sanitize input data
    $onILR = isset($_POST['onILR']) ? 1 : 0;
    $aimID = $_POST['aimID'];
    $cohortID = $_POST['cohortID'];
    $courseID = $_POST['courseID'];
    $learnerID = $_POST['learnerID'];
    $updateAim = $_POST['updateAim'];

    $contractRef = $scdb->get_var("SELECT funderConRef FROM courses WHERE ID = '" . $courseID . "'");
    if (!$contractRef) {
        $contractRef = '';
    }
    $aimDeets = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aimID . "'", ARRAY_A)[0];
    $sofCode = $scdb->get_var("SELECT sof FROM course_cohorts WHERE ID = '" . $cohortID . "'");
    $sof = $scdb->get_var("SELECT sofCode FROM funders WHERE ID = '" . $sofCode . "'");
	
	//error_log('JPSOF: '.$sof);

    $cha = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cohortID . "' AND aimID = '" . $aimID . "'", ARRAY_A)[0];
    if ($cha['deliveryPostcode'] == 99) {
        $deliveryPostcode = $cha['postcodeOther'];
    } elseif ($cha['deliveryPostcode'] == 0) {
        $deliveryPostcode = 'ZZ99 9ZZ';
    } else {
        $deliveryPostcode = $scdb->get_var("SELECT postcode FROM venues WHERE ID = '" . $cha['deliveryPostcode'] . "'");
    }
    //sanitize other inputs as necessary
    $completionStatus = isset($_POST['completionStatus']) ? $_POST['completionStatus'] : '';
    $outcome = isset($_POST['outcome']) ? $_POST['outcome'] : '';
    $dateAchieved = isset($_POST['dateAcheived']) ? $_POST['dateAcheived'] : '';
    $withdrawalReason = isset($_POST['withdrawalReason']) ? $_POST['withdrawalReason'] : '';
    $dateWithdrawn = isset($_POST['dateWithdrawn']) ? $_POST['dateWithdrawn'] : '';
    $AchDate = isset($_POST['AchDate']) ? $_POST['AchDate'] : '';
    $startDate = strtotime($_POST['startDate']);
    $endDate = strtotime($_POST['endDate']);
	$apmA = isset($_POST['apmA']) ? $_POST['apmA'] : '';
	$apmB = isset($_POST['apmB']) ? $_POST['apmB'] : '';
	$apmC = isset($_POST['apmC']) ? $_POST['apmC'] : '';
	$apmD = isset($_POST['apmD']) ? $_POST['apmD'] : '';

    if ($completionStatus == 1) {
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($completionStatus == 2 || $completionStatus == 6) {
        $outcome = $_POST['outcome'];
        $dateAchieved = $dateAchieved;
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($completionStatus == 3) {
        $outcome = '';
        $dateAchieved = '';
        $withdrawalReason = $_POST['withdrawalReason'];
        $dateWithdrawn = $_POST['dateWithdrawn'];
    }

    //example of updating or inserting data
    $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '$learnerID' AND aimID = '$aimID' AND cohortID = '$cohortID'");
    if (!$check) {
        $inserted = $scdb->insert('cohort_aims_results', [
            'cohortID' => $cohortID,
            'aimID' => $aimID,
            'learnerID' => $learnerID,
            'compStatus' => $completionStatus,
            'outcome' => $outcome,
            'AchDate' => $AchDate,
            'dateAcheived' => $dateAchieved,
            'withdrawalReason' => $withdrawalReason,
            'dateWithdrawn' => $dateWithdrawn,
            'startDate' => $startDate,
            'endDate' => $endDate,
			'apmA' => $apmA,
			'apmB' => $apmB,
			'apmC' => $apmC,
			'apmD' => $apmD
        ]);
    } else {
        $updated = $scdb->query("UPDATE cohort_aims_results SET compStatus = '$completionStatus', outcome = '$outcome', AchDate = '$AchDate', dateAcheived = '$dateAchieved', withdrawalReason = '$withdrawalReason', dateWithdrawn = '$dateWithdrawn', startDate = '$startDate', endDate = '$endDate', apmA = '$apmA', apmB = '$apmB', apmC = '$apmC', apmD = '$apmD' WHERE learnerID = '$learnerID' AND aimID = '$aimID' AND cohortID = '$cohortID'");
    }

    if ($onILR == 1) {
        $aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '" . $aimID . "'");
        if ($completionStatus == 3) {
            $LearnActEndDate = $dateWithdrawn;
        } else {
            if ($dateAchieved)
            {
                $LearnActEndDate = $dateAchieved;
            }
            else
            {
                $LearnActEndDate = '';
            }
        }
		if($aimRef == 'Z0010084'){
            $ilrDP = 'ZZ99 9ZZ';
        } else {
            $ilrDP = $deliveryPostcode;
        }
        $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        if (!$ilrCheck) {
            $as = $scdb->get_var("SELECT MAX(aimSeqNumber) FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "'");
            $deets = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND aimType = '1'", ARRAY_A)[0];
            $nas = $as + 1;
			
			
            $inserted = $scdb->insert('on_ilr_aims', [
                'learnerID' => $learnerID,
                'LearnAimRef' => $aimRef,
                'aimSeqNumber' => $nas,
                'aimType' => $aimDeets['aimType'],
                'deliveryPostcode' => $ilrDP,
                'startDate' => date('Y-m-d', $startDate),
                'endDate' => date('Y-m-d', $endDate),
                'fundingModel' => $aimDeets['fundModel'],
                'programmeType' => $aimDeets['progType'],
                'ffi' => 1,
                'sof' => $sof,
                'completionStatus' => $completionStatus,
                'AchDate' => $AchDate,
                'outcome' => $outcome,
                'withdrawalReason' => $withdrawalReason,
                'LearnActEndDate' => $LearnActEndDate,
                'contractRef' => $contractRef,
				'apmA' => $apmA,
                'apmB' => $apmB,
                'apmC' => $apmC,
                'apmD' => $apmD
            ]);
			
		

            // Ensure the progression type of the Aim is a Skills Bootcamp (32)
            if ($aimDeets['progType'] == 32)
            {
                // If aimType is 1 (Programme Aim), continue with checks for Google PMAX
                if ($aimDeets['aimType'] == 1)
                {
                    // Check for a gclid, if there is no gclid, do nothing, else do additional checks and add to performance_max
                    $gclid = $scdb->get_var("SELECT gclID FROM lead_tracking WHERE leadID = '" . $learnerID . "';");
                    if ($gclid)
                    {
                        $pmaxExist = $scdb->get_var("SELECT ID FROM performance_max WHERE gclid = '" . $gclid . "' AND cohortID = '" . $cohortID . "' AND conversionName = 'Milestone 1';");
                        if (!$pmaxExist)
                        {
                            // Retrieve the funding value from Our Aims where the courseID matches current course, start date matches Programme aim and the aimType is 3 (Component Learning Aim Within a Programme)
                            $compoundTotalVal = $scdb->get_var("
                                SELECT
                                    bvl.value
                                FROM course_aims AS ca
                                LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
                                LEFT JOIN cohort_aims AS chta ON (ca.aimID = chta.aimID AND chta.cohortID = '" . $cohortID . "')
                                LEFT JOIN pmax_bootcamps_value_lookup AS bvl ON oa.aimRef = bvl.aimRef
                                WHERE ca.courseID = '" . $courseID . "' AND oa.aimType = 3 AND DATE_FORMAT(chta.start_date, '%Y-%m-%d') = '" . date('Y-m-d', $startDate) . "' AND bvl.aimRef IS NOT NULL
                            ;");

                            // As this is for a Skills Bootcamp, on start of course (when aim is added to ILR), calculate 40% of total value as Milestone 1
                            $conversionValue = $compoundTotalVal * 0.4;

                            // If Skills Bootcamp course AND not on ILR, add to performance_max
                            $inserted = $scdb->insert('performance_max',
                            [
                                'gclid' => $gclid,
                                'conversionName' => 'Milestone 1',
                                'conversionTime' => date('Y-m-d h:i:s', $startDate),
                                'conversionValue' => $conversionValue,
                                'cohortID' => $cohortID
                            ]);
                        }
                    }
                }
            }
        } else {
            $updated = $scdb->query("UPDATE on_ilr_aims SET sof = '".$sof."', startDate = '" . date('Y-m-d', $startDate) . "', endDate = '" . date('Y-m-d', $endDate) . "', AchDate = '" . $AchDate . "', completionStatus = '" . $completionStatus . "', outcome = '" . $outcome . "', withdrawalReason = '" . $withdrawalReason . "', LearnActEndDate = '" . $LearnActEndDate . "', apmA = '$apmA', apmB = '$apmB', apmC = '$apmC', apmD = '$apmD' WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
            
            // Ensure the progression type of the Aim is a Skills Bootcamp (32)
            if ($aimDeets['progType'] == 32)
            {
                // If aimType is 1 (Programme Aim), continue with checks for Google PMAX
                if ($aimDeets['aimType'] == 1)
                {
                    // Check that the completion status is 2 (Completed) AND outcome is set to 1 (Achieved)
                    if ($completionStatus == 2 && $outcome == 1)
                    {
                        // Check for a gclid, if there is no gclid, do nothing, else do additional checks and add to performance_max
                        $gclid = $scdb->get_var("SELECT gclID FROM lead_tracking WHERE leadID = '" . $learnerID . "';");
                        if ($gclid)
                        {
                            $pmaxExist = $scdb->get_var("SELECT ID FROM performance_max WHERE gclid = '" . $gclid . "' AND cohortID = '" . $cohortID . "' AND conversionName = 'Milestone 3';");
                            if (!$pmaxExist)
                            {
                                // Retrieve the funding value from Our Aims where the courseID matches current course, start date matches Programme aim and the aimType is 1 (Programme Aim)
                                $compoundTotalVal = $scdb->get_var("
                                    SELECT
                                        bvl.value
                                    FROM course_aims AS ca
                                    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
                                    LEFT JOIN cohort_aims AS chta ON (ca.aimID = chta.aimID AND chta.cohortID = '" . $cohortID . "')
                                    LEFT JOIN pmax_bootcamps_value_lookup AS bvl ON oa.aimRef = bvl.aimRef
                                    WHERE ca.courseID = '" . $courseID . "' AND oa.aimType = 3 AND DATE_FORMAT(chta.start_date, '%Y-%m-%d') = '" . date('Y-m-d', $startDate) . "' AND bvl.aimRef IS NOT NULL
                                ;");
    
                                // As this is for a Skills Bootcamp, on completion of course and outcome is achieved, calculate 30% of total value as Milestone 3
                                $conversionValue = $compoundTotalVal * 0.3;
    
                                // If Skills Bootcamp course AND on ILR, add to performance_max
                                $inserted = $scdb->insert('performance_max',
                                [
                                    'gclid' => $gclid,
                                    'conversionName' => 'Milestone 3',
                                    'conversionTime' => date('Y-m-d h:i:s', strtotime($LearnActEndDate)),
                                    'conversionValue' => $conversionValue,
                                    'cohortID' => $cohortID
                                ]);
                            }
                        }
                    }
                }
            }
        }
    } else {
        $aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '" . $aimID . "'");
        $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        if ($ilrCheck) {
            $deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        }
    }


    if (isset($_POST['famType']) && isset($_POST['famCodes'])) {

        //logToLukesLog("Starting FAM processing");

        $deleteQuery = "DELETE FROM learner_learningDeliveryFAM 
        WHERE aimID = '$aimID' 
        AND learnerID = '$learnerID'
        AND famLOC = '2'";
        $deleteResult = $scdb->query($deleteQuery);
        //logToLukesLog("Delete query result:", $deleteResult);

        $famTypes = $_POST['famType'];
        $famCodes = $_POST['famCodes'];

        //logToLukesLog("Processing FAM Types:", $famTypes);

        foreach ($famTypes as $index => $famType) {
            //logToLukesLog("Processing FAM Type:", $famType);

            // Skip if FAM type is empty
            if (empty($famType)) {
                //logToLukesLog("Skipping empty FAM type");
                continue;
            }

            // Get codes for this FAM type
            if (isset($famCodes[$famType])) {
                $rawCodes = $famCodes[$famType];
                //logToLukesLog("Raw codes:", $rawCodes);

                // Handle case where codes come in as array
                if (is_array($rawCodes)) {
                    $jsonString = $rawCodes[0]; // Get the JSON string from array
                    //logToLukesLog("JSON string from array:", $jsonString);

                    // Parse the JSON string
                    $codes = json_decode($jsonString, true);
                    //logToLukesLog("Decoded codes:", $codes);

                    if (is_array($codes)) {
                        foreach ($codes as $code) {
                            //logToLukesLog("Processing code:", $code);

                            // Prepare data for insert
                            $insertData = [
                                'aimID' => $aimID,
                                'learnerID' => $learnerID,
                                'famType' => $famType,
                                'famCode' => $code,
                                'famLOC' => '2'
                            ];
                            //logToLukesLog("Insert data prepared:", $insertData);

                            try {
                                // Use simpleInsert function
                                $insertResult = simpleInsert('learner_learningDeliveryFAM', $insertData);
                                //logToLukesLog("Insert result:", $insertResult);
                            } catch (Exception $e) {
                                //logToLukesLog("Insert error:", $e->getMessage());
                            }
                        }
                    } else {
                        //logToLukesLog("Failed to decode JSON string:", $jsonString);
                        //logToLukesLog("JSON error:", json_last_error_msg());
                    }
                } else {
                    //logToLukesLog("Unexpected format for codes - not an array:", $rawCodes);
                }
            } else {
                //logToLukesLog("No codes found for FAM type $famType");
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
