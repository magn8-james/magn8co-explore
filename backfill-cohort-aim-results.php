

<?php

include "load.php";

$allLearnerCourseRecords = $scdb->get_results("SELECT * FROM learner_courses");



function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/lukeTesting.log';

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
// Function to fetch form details


foreach ($allLearnerCourseRecords as $record) {

    $currentLearnerID = $record->learnerID;
    $currentCourseID = $record->courseID;
    $currentCohortID = $record->cohortID;

    $allAimsForCourse = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $currentCourseID . "'");

    foreach ($allAimsForCourse as $eachAim) {


        //check for any existing data
        $checkForExistingData = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE 
        aimID = '" . $eachAim->aimID . "' 
        AND cohortID = '" . $currentCohortID . "' 
        AND learnerID = '" . $currentLearnerID . "'");

        //there is not existing data
        if (!$checkForExistingData) {
            //otherwise start to populate with backfilled data
            //fetch the start and end date of the aim cohort aims
            $startAndEnd = $scdb->get_row("SELECT start_date, end_date FROM cohort_aims WHERE aimID = '" . $eachAim->aimID . "' AND cohortID = '" . $currentCohortID . "'");

            //convert the start and end dates to timestamps
            $startDateTimestamp = strtotime($startAndEnd->start_date);
            $endDateTimestamp = strtotime($startAndEnd->end_date);


            //insert new data into cohort aim results
            $scdb->insert('cohort_aims_results', [
                'cohortID' => $currentCohortID,
                'aimID' => $eachAim->aimID,
                'learnerID' => $currentLearnerID,
                'compStatus' => 1,
                'outcome' => 0,
                'startDate' => $startDateTimestamp,
                'endDate' => $endDateTimestamp
            ]);
        }
    }
}




?>