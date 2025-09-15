<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

function outputCSV($data) 
{
    $outputBuffer = fopen("php://output", 'w');
    foreach($data as $val) 
    {
        fputcsv($outputBuffer, $val);
    }
    fclose($outputBuffer);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['download_file'] == 'download_file') 
{
    if (isset($_POST['file_type']) && $_POST['file_type'] == 1)
    {
        $result[0]['file_type'] = "File Type";
        $result[0]['learner_id'] = "Learner ID";
        $result[0]['cohort_aim_id'] = "Cohort Aim ID";
        $result[0]['date'] = "Date";
        $result[0]['start_time'] = "Start Time";
        $result[0]['end_time'] = "End Time";
        $result[0]['mark'] = "Mark";
        $result[0]['lateness'] = "Lateness";
        $result[0]['reason'] = "Reason";
        $result[0]['comments'] = "Comments";
        $result[0]['tutor_report'] = "Tutor Report";

        $learners = $scdb->get_results("SELECT * FROM learner_prison_courses WHERE cohortID = " . $_POST['ccid'] . ";");
        foreach ($learners AS $key => $learner)
        {
            $result[$key + 1]['file_type'] = $_POST['file_type'];
            $result[$key + 1]['learner_id'] = $learner->learnerID;
            $result[$key + 1]['cohort_aim_id'] = isset($_POST['cohortAimID']) ? $_POST['cohortAimID'] : "";
        }

        $now = date('Y-m-d h:i:s');
        $filename = "Register_Template_".$now;

        header("Content-type: text/csv");
        header("Content-Disposition: attachment; filename={$filename}.csv");
        header("Pragma: no-cache");
        header("Expires: 0");
    
        outputCSV($result);
    }
    else if (isset($_POST['file_type']) && $_POST['file_type'] == 2)
    {
        $result[0]['file_type'] = "File Type (DO NOT EDIT)";
        $result[0]['learner_id'] = "Learner ID (DO NOT EDIT)";
        $result[0]['first_name'] = "First Name";
        $result[0]['last_name'] = "Last Name";
        $result[0]['address1'] = "Address Line 1";
        $result[0]['address2'] = "Address Line 2";
        $result[0]['address3'] = "Address Line 3";
        $result[0]['postcode'] = "Postcode";
        $result[0]['email_address'] = "Email Address";
        $result[0]['phone_number'] = "Phone Number";
        $result[0]['gender'] = "Gender (Male/Female)";
        $result[0]['dob'] = "DOB";
        $result[0]['ni'] = "National Insurance Number";
        $result[0]['driving_license'] = "Do they have a full driving license? (Yes/No)";
        $result[0]['vehicle'] = "Do they have access to a vehicle? (Yes/No)";
        $result[0]['served'] = "Have they served in the armed forces? (Yes/No)";
        $result[0]['cv'] = "Do they have a CV? (Yes/No)";
        $result[0]['unable'] = "Are there days they are unable to work? (Yes/No)";
        $result[0]['unable_info'] = "Which days are they unable to work?";
        $result[0]['health'] = "Do they have any health conditions or disabilities?";
        $result[0]['release_date'] = "Release Date";
        $result[0]['release_area'] = "Release Area";
        $result[0]['release_type'] = "Are they being released into AP or direct home? (AP/Home)";
        $result[0]['delay'] = "How long after release do they want to start work?";
        $result[0]['restrictions'] = "Do they have any license restrictions?";
        $result[0]['quals'] = "Have they completed any other qualifications?";
        $result[0]['goals'] = "What are their career goals?";

        $learners = $scdb->get_results("SELECT * FROM learner_prison_courses lpc LEFT JOIN prison_leads pl ON lpc.learnerID = pl.ID WHERE lpc.cohortID = " . $_POST['ccid'] . ";");
        foreach ($learners AS $key => $learner)
        {
            $result[$key + 1]['file_type'] = $_POST['file_type'];
            $result[$key + 1]['learner_id'] = isset($learner->learnerID) ? $learner->learnerID : "";
            $result[$key + 1]['first_name'] = isset($learner->firstName) ? $learner->firstName : "";
            $result[$key + 1]['last_name'] = isset($learner->lastName) ? $learner->lastName : "";
            $result[$key + 1]['address1'] = isset($learner->address1) ? $learner->address1 : "";
            $result[$key + 1]['address2'] = isset($learner->address2) ? $learner->address2 : "";
            $result[$key + 1]['address3'] = isset($learner->address3) ? $learner->address3 : "";
            $result[$key + 1]['postcode'] = isset($learner->postcode) ? $learner->postcode : "";
            $result[$key + 1]['email_address'] = isset($learner->emailAddress) ? $learner->emailAddress : "";
            $result[$key + 1]['phone_number'] = isset($learner->tel) ? $learner->tel : "";
            $result[$key + 1]['gender'] = isset($learner->gender) ? $learner->gender : "";
            $result[$key + 1]['dob'] = isset($learner->dob) ? $learner->dob : "";
            $result[$key + 1]['ni'] = isset($learner->ni) ? $learner->ni : "";
            $result[$key + 1]['driving_license'] = isset($learner->license) ? $learner->license : "";
            $result[$key + 1]['vehicle'] = isset($learner->vehicle) ? $learner->vehicle : "";
            $result[$key + 1]['served'] = isset($learner->served) ? $learner->served : "";
            $result[$key + 1]['cv'] = isset($learner->cv) ? $learner->cv : "";
            $result[$key + 1]['unable'] = isset($learner->unable) ? $learner->unable : "";
            $result[$key + 1]['unable_info'] = isset($learner->unableInfo) ? $learner->unableInfo : "";
            $result[$key + 1]['health'] = isset($learner->health) ? $learner->health : "";
            $result[$key + 1]['release_date'] = isset($learner->releaseDate) ? $learner->releaseDate : "";
            $result[$key + 1]['release_area'] = isset($learner->releaseArea) ? $learner->releaseArea : "";
            $result[$key + 1]['release_type'] = isset($learner->releaseType) ? $learner->releaseType : "";
            $result[$key + 1]['delay'] = isset($learner->workDelay) ? $learner->workDelay : "";
            $result[$key + 1]['restrictions'] = isset($learner->licenseRestrictions) ? $learner->licenseRestrictions : "";
            $result[$key + 1]['quals'] = isset($learner->otherQuals) ? $learner->otherQuals : "";
            $result[$key + 1]['goals'] = isset($learner->careerGoals) ? $learner->careerGoals : "";
        }

        $learnerNum = count($learners);

        for ($i = 1; $i + count($learners) <= 20; $i++)
        {
            $result[$i + $learnerNum]['file_type'] = $_POST['file_type'];
            $result[$i + $learnerNum]['learner_id'] = "A" . $i;
        }

        $now = date('Y-m-d h:i:s');
        $filename = "Onboarding_Template_".$now;

        header("Content-type: text/csv");
        header("Content-Disposition: attachment; filename={$filename}.csv");
        header("Pragma: no-cache");
        header("Expires: 0");
    
        outputCSV($result);
    }
}

header("Location: view-prison-cohort.php?cid=" . $_POST['cid'] . "&ccid=" . $_POST['ccid']);