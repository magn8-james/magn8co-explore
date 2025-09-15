<?php
include 'load.php';
include 'send-email.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$s = getStatus();
$cus = getCustomer();
$learnerID = $cus['ID'];
$learnerTabs = $scdb->get_row("SELECT optionValue from admin_options WHERE optionName = 'learnerTabs';");
$learnerTabs = unserialize($learnerTabs->optionValue);
$displayTabs = [];

foreach ($learnerTabs as $tab) {
    $tab->value == 1 ? array_push($displayTabs, $tab->name) : null;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['begin_assessment'] == 'begin_assessment') {
    $subjects = '';
    if (isset($_POST['subjects'])) {
        for ($i = 0; $i < count($_POST['subjects']); $i++) {
            if ($i > 0) {
                $subjects .= "_" . $_POST['subjects'][$i];
            } else {
                $subjects .= $_POST['subjects'][$i];
            }
        }
        $security = rand(100000000, 999999999);
        $inserted = $scdb->query("UPDATE leads SET assessmentSecurity = '" . $security . "' WHERE ID = '" . $cus['ID'] . "'");
        header('Location: skills-assessment.php?id=' . $cus['ID'] . '&security=' . $security . '&subjects=' . $subjects);
    } else {
        var_dump($subjects);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['redo_assessment'] == 'redo_assessment') {
    $inserted = $scdb->query("DELETE from learner_answered_questions WHERE learnerID = '" . $cus['ID'] . "';");
    header('Location: view-learner.php');
}

// if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['gen_paperwork'] == 'gen_paperwork') {
//     //var_dump($_POST);
//     if ($_POST['paperwork'] == 1) {
//         $nextlink = 'generateGLA.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 2) {
//         $nextlink = 'generateGMCA.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 3) {
//         $nextlink = 'generateWMCA.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 4) {
//         $nextlink = 'generateDFE_Bootcamp.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 5) {
//         $nextlink = 'generateWM_Bootcamp.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 6) {
//         $inserted = $scdb->insert('laptop_loan', ['leadID' => $cus['ID'], 'fullName' => $cus['firstName'] . ' ' . $cus['lastName'], 'dateAssigned' => $_POST['dateAssigned'], 'dateReturned' => $_POST['dateReturned']]);
//         $nextlink = 'generateLaptopLoan.php?id=' . $cus['ID'];
//     } elseif ($_POST['paperwork'] == 7) {
//         $nextlink = 'generateTVCA.php?id=' . $cus['ID'];
//     }

//     header('Location: ' . $nextlink);
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendReferralCode'] == 'sendReferralCode') {
    $referralCode = rand(1000000000, 9999999999);
    $updated = $scdb->query(
        "UPDATE leads SET
        referralCode = '" . $referralCode . "',
        referralCodeSent = '" . time() . "'
        WHERE ID = '" . $cus['ID'] . "';"
    );
    sendReferralEmail($cus['ID'], $referralCode);
    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Referral code sent", 'userID' => $auid]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateStatus'] == 'updateStatus') {
    if ($_POST['status'] == 5) {
        $assessLoc = isset($_POST['ass_location']) ? $_POST['ass_location'] : '';
        $assessDate = isset($_POST['ass_date_' . $assessLoc]) ? $_POST['ass_date_' . $assessLoc] : '';
        $assessNote = isset($_POST['ass_note']) ? $_POST['ass_note'] : '';
        $updated = $scdb->query("UPDATE leads SET status = '" . $_POST['status'] . "', statusUpdate = '" . date('Y-m-d G:i:s') . "', assessmentID = '" . $assessDate . "', assNote = '" . $assessNote . "' WHERE ID = '" . $cus['ID'] . "'");

        $scdb->insert('class_attendance', [
            'classID' => $assessDate,
            'leadID' => $cus['ID'],
            'note' => $assessNote ?: 'NULL'
        ]);
    } elseif ($_POST['status'] == 6) {
        $archiveReason = isset($_POST['archive_reason']) ? $_POST['archive_reason'] : '';
        $updated = $scdb->query("UPDATE leads SET status = '" . $_POST['status'] . "', statusUpdate = '" . date('Y-m-d G:i:s') . "', archiveReason = '" . $archiveReason . "' WHERE ID = '" . $cus['ID'] . "'");
    } else {

        $emCheck = $scdb->get_results("SELECT * FROM emails WHERE statusID = '" . $_POST['status'] . "'", ARRAY_A)[0];
        if ($emCheck) {

            include('inc/status-send-email.php');
        }

        $updated = $scdb->query("UPDATE leads SET status = '" . $_POST['status'] . "', statusUpdate = '" . date('Y-m-d G:i:s') . "' WHERE ID = '" . $cus['ID'] . "'");
    }

    $st = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $_POST['status'] . "'", ARRAY_A)[0];
    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Status manually changed to '" . $st['status'] . "'", 'userID' => $auid]);
    $inserted = $scdb->insert('status_history', ['leadID' => $cus['ID'], 'status' => $_POST['status'], 'userID' => $auid]);
    $s = $_POST['status'];
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateAim'])) {
    $aimID = $_POST['updateAim'];
    $cohortID = $_POST['cohortID']; // Fetch the cohortID from POST data

    $completionStatus = isset($_POST['completionStatus']) ? $_POST['completionStatus'] : '';
    $outcome = '';
    $dateAcheived = '';
    $withdrawalReason = '';
    $dateWithdrawn = '';

    if ($_POST['completionStatus'] == 1 || $_POST['completionStatus'] == 6) {
        $outcome = '';
        $dateAcheived = '';
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($_POST['completionStatus'] == 2) {
        $outcome = $_POST['outcome'];
        $dateAcheived = $_POST['dateAcheived'];
        $withdrawalReason = '';
        $dateWithdrawn = '';
    } elseif ($_POST['completionStatus'] == 3) {
        $outcome = '';
        $dateAcheived = '';
        $withdrawalReason = $_POST['withdrawalReason'];
        $dateWithdrawn = $_POST['dateWithdrawn'];
    }
    $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $aimID . "' AND cohortID = '" . $cohortID . "'");
    if (!$check) {
        $inserted = $scdb->insert('cohort_aims_results', [
            'cohortID' => $cohortID,
            'aimID' => $aimID,
            'learnerID' => $cus['ID'],
            'compStatus' => $completionStatus,
            'outcome' => $outcome,
            'dateAcheived' => $dateAcheived,
            'withdrawalReason' => $withdrawalReason,
            'dateWithdrawn' => $dateWithdrawn
        ]);
    } else {
        $updated = $scdb->query("UPDATE cohort_aims_results SET compStatus = '" . $completionStatus . "', outcome = '" . $outcome . "', dateAcheived = '" . $dateAcheived . "', withdrawalReason = '" . $withdrawalReason . "', dateWithdrawn = '" . $dateWithdrawn . "' WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $aimID . "' AND cohortID = '" . $cohortID . "'");
    }

    $onILR = isset($_POST['onILR']) ? 1 : 0;

    if ($onILR == 1) {
        $aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '" . $aimID . "'");
        if ($completionStatus == 3) {
            $LearnActEndDate = $dateWithdrawn;
        } else {
            $LearnActEndDate = $dateAcheived;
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
                'aimType' => 4,
                'deliveryPostcode' => 'ZZ99 9ZZ',
                'startDate' => $_POST['startDate'],
                'endDate' => $_POST['endDate'],
                'fundingModel' => 38,
                'ffi' => 1,
                'sof' => 116,
                'completionStatus' => $completionStatus,
                'outcome' => $outcome,
                'withdrawalReason' => $withdrawalReason,
                'LearnActEndDate' => $LearnActEndDate
            ]);
        } else {
            $updated = $scdb->query("UPDATE on_ilr_aims SET startDate = '" . $_POST['startDate'] . "', endDate = '" . $_POST['endDate'] . "', completionStatus = '" . $completionStatus . "', outcome = '" . $outcome . "', withdrawalReason = '" . $withdrawalReason . "', LearnActEndDate = '" . $LearnActEndDate . "' WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        }
    } else {
        $aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '" . $aimID . "'");
        $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        if ($ilrCheck) {
            $deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE learnerID = '" . $learnerID . "' AND LearnAimRef = '" . $aimRef . "'");
        }
    }

    // Updating LDM Codes
    if (isset($_POST['ldm_' . $aimID])) {
        $ldmCodes = $_POST['ldm_' . $aimID];
        $scdb->query("DELETE FROM learner_aim_ldm_codes WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $aimID . "'");
        foreach ($ldmCodes as $ldmCode) {
            $scdb->insert('learner_aim_ldm_codes', [
                'learnerID' => $cus['ID'],
                'aimID' => $aimID,
                'ldmCode' => isset($ldmCode) ? $ldmCode : ''
            ]);
        }
    }

    // Updating DAM Codes
    if (isset($_POST['dam_' . $aimID])) {
        $damCodes = $_POST['dam_' . $aimID];
        $scdb->query("DELETE FROM learner_aim_dam_codes WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $aimID . "'");
        foreach ($damCodes as $damCode) {
            $scdb->insert('learner_aim_dam_codes', [
                'learnerID' => $cus['ID'],
                'aimID' => $aimID,
                'damCode' => isset($damCode) ? $damCode : ''
            ]);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_milestone'] == 'add_milestone') {
    $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_milestone_results WHERE learnerID = '" . $_POST['learnerID'] . "' AND aimID = '" . $_POST['aimID'] . "'");
    if (!$check) {
        $inserted = $scdb->insert('cohort_aims_milestone_results', [
            'cohortID' => $_POST['cohortID'],
            'courseID' => $_POST['courseID'],
            'aimID' => $_POST['aimID'],
            'learnerID' => $_POST['learnerID']
        ]);
    }
    //redirect to the same page to clear POST data
    header("Location: " . $_SERVER['PHP_SELF']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCareersCoach'] == 'updateCareersCoach') {
    $selectedUserID = $_POST['careersCoach'];
    if (!empty($selectedUserID)) {
        $updated = $scdb->query("UPDATE leads SET careersCoach = '" . $selectedUserID . "' WHERE ID = '" . $cus['ID'] . "'");
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_note'] == 'add_note') {
    $inserted = $scdb->insert('customer_notes', ['leadID' => $cus['ID'], 'note' => $_POST['note'], 'userID' => $auid]);
    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "New note left on account.'", 'userID' => $auid]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addDestination'] == 'addDestination') {
    $OutType = isset($_POST['OutType']) ? $_POST['OutType'] : '';
    if ($OutType) {
        $OutCode = $_POST['OutType_' . $OutType];
        $OutStartDate = $_POST['OutStartDate'];
        $inserted = $scdb->insert('destination', ['learnerID' => $cus['ID'], 'OutType' => $OutType, 'OutCode' => $OutCode, 'OutStartDate' => $OutStartDate, 'OutCollDate' => date('Y-m-d')]);
        $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Destination record added", 'userID' => $auid]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editDestination'] == 'editDestination') {
    $recordID = isset($_POST['recordID']) ? $_POST['recordID'] : '';
    $OutType = isset($_POST['editOutType']) ? $_POST['editOutType'] : '';
    $OutCode = isset($_POST['editOutType_' . $OutType]) ? $_POST['editOutType_' . $OutType] : '';
    $OutStartDate = isset($_POST['editOutStartDate']) ? $_POST['editOutStartDate'] : '';

    if ($recordID && $OutType && $OutCode && $OutStartDate) {
        $updated = $scdb->query("UPDATE destination 
            SET OutType = '" . addslashes($OutType) . "', 
                OutCode = '" . addslashes($OutCode) . "', 
                OutStartDate = '" . addslashes($OutStartDate) . "' 
            WHERE ID = '" . addslashes($recordID) . "'");

        $scdb->insert('learner_history', [
            'leadID' => $cus['ID'],
            'action' => "Destination record edited",
            'userID' => $auid
        ]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
    if ($_FILES['fileToUpload']['size'] > 0) 
    {
        $fileName = uploadFile($_FILES["fileToUpload"], "/learner_docs/");
        $docTitle = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        $fileType = isset($_POST['file_type']) ? addslashes($_POST['file_type']) : 0;

        $delete = 'null';
        if ($_POST['delete']) 
        {
            $delete = date("Y-m-d H:i:s", strtotime("+ $_POST[delete] years"));
        }

        $inserted = $scdb->insert('learner_docs', 
        [
            'leadID' => $cus['ID'], 
            'docName' => $fileName, 
            'displayName' => $docTitle, 
            'fileType' => $fileType, 
            'agentID' => $auid, 
            'deleteDate' => $delete
        ]);
        $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "The document - '" . $docTitle . "' was uploaded", 'userID' => $auid]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['reset_password'] == 'reset_password') {
    $firstName = $scdb->get_row("SELECT firstName FROM onboarding_contact_details WHERE leadID = '" . $cus['ID'] . "';")->firstName;
    $newPassword = password_hash($firstName . "123!", PASSWORD_BCRYPT);
    $updated = $scdb->query("UPDATE learner_accounts SET learnerPassword = '" . $newPassword . "', resetPassword = '1' WHERE learnerID = '" . $cus['ID'] . "';");
    $resetMessage = "This user's password has been reset. Their new password is: " . $firstName . "123!";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createLearnerAccount'] == 'createLearnerAccount') 
{
    $firstName = $scdb->get_row("SELECT firstName FROM onboarding_contact_details WHERE leadID = '" . $cus['ID'] . "';")->firstName;
    $newPassword = password_hash($firstName . "123!", PASSWORD_BCRYPT);
    $inserted = $scdb->insert("learner_accounts",
    [
        "learnerID" => $cus['ID'],
        "email" => $cus['emailAddress'],
        "learnerPassword" => $newPassword,
        "resetPassword" => 1,
        "active" => 1
    ]);
    sendLearnerAccountCreatedEmail($firstName, $cus['emailAddress'], $firstName . "123!");
    $accountCreatedMessage = "Successfully Created Learner Account. Their details have been emailed to them.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['save_progress'] == 'save_progress') {
    $documentTypes = isset($_POST['documentTypes']) ? serialize($_POST['documentTypes']) : 0;
    // $documentChecks = isset($_POST['documentChecks']) ? serialize($_POST['documentChecks']) : 0;
    // $allAccepted = count($_POST['documentTypes']) == count($_POST['documentChecks']) ? 1 : 0;
    $updated = $scdb->query("UPDATE leads SET expectedDocs = '" . $documentTypes . "' WHERE ID = '" . $cus['ID'] . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['resolveRejection'] == 'resolveRejection') {
    $docID = isset($_POST['docID']) ? addslashes($_POST['docID']) : 0;
    $updated = $scdb->query(
        "UPDATE learner_docs SET
active = '0'
WHERE ID = '" . $docID . "';"
    );

    $remaining = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND checked = 2 AND active = 1;");
    if ($remaining == 0) {
        $deleted = $scdb->query("DELETE FROM flags WHERE subjectID = '" . $cus['ID'] . "' AND subjectType = 'learner' AND flagType = 7;");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendEmail'] == 'sendEmail') {
    $noContact = $scdb->get_var("SELECT COUNT(ID) FROM flags WHERE subjectID = '" . $cus['ID'] . "' AND subjectType = 'learner' AND flagType = 8;");
    $cohort = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "' AND active = 1 ORDER BY ID DESC;");
    if ($noContact < 1) {
        $emailResponse = sendEmail($cus['ID'], $cohort, $_POST['email_type']);
        if ($emailResponse == "success") {
            header('Location: view-learner.php');
        }
    } else {
        $noEmailMessage = "This learner has been marked as do not contact. This email has not been sent.";
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['scheduleReview'] == 'scheduleReview') {
    $date = date('Y-m-d', strtotime($_POST['reviewDate']));
    $reviewDate = date('d/m/Y', strtotime($_POST['reviewDate']));
    $tutors = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");
    $tutorName = $tutors->firstName . " " . $tutors->lastName;

    $companyName = company_name();
    $subject = "1 to 1 Review Scheduled for " . $reviewDate;
    $emailContent = "
    <p>Hi " . $cus['firstName'] . ",</p>
    <p>" . $companyName . " have scheduled a 1 to 1 review with you for <strong>" . $reviewDate . "</strong>.</p>
    <p>This 1 to 1 review is scheduled with:</p>
    <p><strong>" . $tutorName . "</strong></p>
    <p>If you have any questions or need to discuss this 1 to 1 review before the scheduled date, please contact your tutor.</p>
    ";
    $sendEmail = send_email_to($cus['ID'], $subject, $emailContent);

    $inserted = $scdb->insert('learner_reviews', [
        'leadID' => $cus['ID'],
        'scheduled' => $date
    ]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['exportLearner'] == 'exportLearner') {
    header("Location:view-learners.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['pullIA'] == 'pullIA') {
    $accessKey = "68F1F674";
    $secretKey = "CD25A7C145FF4CB18412E2FC";
    $IAError = array();
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_USERPWD, $accessKey . ":" . $secretKey);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "content-type: application/json",
        "content-length: 0"
    ));

    // $url = "https://live2api.bksblive2.co.uk/api/courses/allCourses";

    // curl_setopt($ch, CURLOPT_URL, $url);

    // $response = curl_exec($ch);

    // if ($response === false) {
    //     $error = curl_error($ch);
    //     echo "cURL Error: $error";
    // } else {
    //     // Decode the JSON response
    //     $courses = json_decode($response, true);

    //     // Check if decoding was successful
    //     if (json_last_error() === JSON_ERROR_NONE) {
    //         // Print the courses array
    //         echo "<pre>";
    //         print_r($courses);
    //         echo "</pre>";
    //     } else {
    //         echo "JSON Decode Error: " . json_last_error_msg();
    //     }
    // }

    // $url = "https://live2api.bksblive2.co.uk/api/users/user/getUserId?username=" . $cus['emailAddress'];
    // curl_setopt($ch, CURLOPT_URL, $url);
    // $BKSBID = curl_exec($ch);

    // var_dump($BKSBID);

    // $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/all?page=1&recordsPerPage=1";

    // curl_setopt($ch, CURLOPT_URL, $url);

    // $response = curl_exec($ch);

    // if ($response === false) {
    //     $error = curl_error($ch);
    //     echo "cURL Error: $error";
    // } else {
    //     // Decode the JSON response
    //     $courses = json_decode($response, true);

    //     // Check if decoding was successful
    //     if (json_last_error() === JSON_ERROR_NONE) {
    //         // Print the courses array
    //         echo "<pre>";
    //         print_r($courses);
    //         echo "</pre>";
    //     } else {
    //         echo "JSON Decode Error: " . json_last_error_msg();
    //     }
    // }

    // curl_close($ch);

    $url = "https://live2api.bksblive2.co.uk/api/users/user/getUserId?username=" . $cus['emailAddress'];
    curl_setopt($ch, CURLOPT_URL, $url);
    $BKSBID = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "curl error: " . curl_error($ch);
    } else if (strpos($BKSBID, "user") >= 1) {
        array_push($IAError, "This learner does not have a BKSB account with the same email address.");
    } else {
        //ICT
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=ICT_BAS";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'ict';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
                        result = '" . $result . "',
                        date = '" . date("Y-m-d", strtotime($date)) . "'
                        WHERE leadID = '" . $cus['ID'] . "' AND subject = 'ict';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "ict",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No ICT results were found.");
            }
        }

        //MATHS
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=MATHS_NEW";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'maths';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
                        result = '" . $result . "',
                        date = '" . date("Y-m-d", strtotime($date)) . "'
                        WHERE leadID = '" . $cus['ID'] . "' AND subject = 'maths';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "maths",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No Maths results were found.");
            }
        }

        //ENGLISH
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=ENG_NEW";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'english';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
    result = '" . $result . "',
    date = '" . date("Y-m-d", strtotime($date)) . "'
    WHERE leadID = '" . $cus['ID'] . "' AND subject = 'english';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "english",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No English results were found.");
            }
        }
    }
    curl_close($ch);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createCanvasUser'] == 'createCanvasUser') {
    $accessKey = "68F1F674";
    $secretKey = "f6HUJRM2KxVQaPAxvDMQTrKrhPKkUkvURx6hV2nEzAG4AyhvrZtVcNmBDZGn9ukW";
    $IAError = array();
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_USERPWD, $accessKey . ":" . $secretKey);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt(
        $ch,
        CURLOPT_HTTPHEADER,
        array(
            "content-type: application/json",
            "content-length: 0"
        )
    );

    $url = "https://live2api.bksblive2.co.uk/api/users/user/getUserId?username=" . $cus['emailAddress'];
    curl_setopt($ch, CURLOPT_URL, $url);
    $BKSBID = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "curl error: " . curl_error($ch);
    } else if (strpos($BKSBID, "user") >= 1) {
        array_push($IAError, "This learner does not have a BKSB account with the same email address.");
    } else {
        //ICT
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=ICT_BAS";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'ict';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
    result = '" . $result . "',
    date = '" . date("Y-m-d", strtotime($date)) . "'
    WHERE leadID = '" . $cus['ID'] . "' AND subject = 'ict';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "ict",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No ICT results were found.");
            }
        }

        //MATHS
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=FS_MATHS_REF";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'maths';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
    result = '" . $result . "',
    date = '" . date("Y-m-d", strtotime($date)) . "'
    WHERE leadID = '" . $cus['ID'] . "' AND subject = 'maths';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "maths",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No Maths results were found.");
            }
        }

        //ENGLISH
        $url = "https://live2api.bksblive2.co.uk/api/results/initialAssessment/" . $BKSBID . "/bySubject?page=1&recordsPerPage=1&courseSubject=FS_ENG_REF";
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo "curl error: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            if (count($data["InitialAssessmentResults"]) != 0) {
                $result = $data["InitialAssessmentResults"][0]["Result"];
                $date = $data["InitialAssessmentResults"][0]["ResultDate"];

                $check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessments WHERE leadID = '" . $cus['ID'] . "' AND subject = 'english';");
                if ($check >= 1) {
                    $updated = $scdb->query(
                        "UPDATE learner_initial_assessments SET
    result = '" . $result . "',
    date = '" . date("Y-m-d", strtotime($date)) . "'
    WHERE leadID = '" . $cus['ID'] . "' AND subject = 'english';"
                    );
                } else {
                    $inserted = $scdb->insert(
                        "learner_initial_assessments",
                        [
                            "leadID" => $cus['ID'],
                            "subject" => "english",
                            "result" => $result,
                            "date" => date("Y-m-d", strtotime($date))
                        ]
                    );
                }
            } else {
                array_push($IAError, "No English results were found.");
            }
        }
    }
    curl_close($ch);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateOwner'] == 'updateOwner') {
    $owner = isset($_POST['owner']) ? addslashes($_POST['owner']) : '';
    $updated = $scdb->query("UPDATE leads SET resourceID = '" . $owner . "' WHERE ID = '" . $cus['ID'] . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addInterview'] == 'addInterview') {



    $stageID = isset($_POST['interviewStage']) ? $_POST['interviewStage'] : '';
    $interviewDate = isset($_POST['interviewDate']) ? $_POST['interviewDate'] : '';
    $interviewEmployer = isset($_POST['interviewEmployer']) ? $_POST['interviewEmployer'] : '';
    $interviewFeedback = isset($_POST['interviewFeedback']) ? $_POST['interviewFeedback'] : '';
    $interviewStatus = isset($_POST['interviewStatus']) ? $_POST['interviewStatus'] : '';


    $inserted = $scdb->insert('learner_interviews', ['leadID' => $cus['ID'], 'stageID' => $stageID, 'interviewDate' => $interviewDate, 'status' => $interviewStatus, 'interviewEmployer' => $interviewEmployer, 'interviewFeedback' => $interviewFeedback, 'userID' => $auid]);
    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Interview record added", 'userID' => $auid]);


    header('Location: view-learner.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editInterview'] == 'editInterview') {
    $stageID = isset($_POST['editInterviewStage']) ? $_POST['editInterviewStage'] : '';
    $interviewDate = isset($_POST['editInterviewDate']) ? $_POST['editInterviewDate'] : '';
    $interviewEmployer = isset($_POST['editInterviewEmployer']) ? $_POST['editInterviewEmployer'] : '';
    $interviewFeedback = isset($_POST['editInterviewFeedback']) ? $_POST['editInterviewFeedback'] : '';
    $interviewStatus = isset($_POST['editInterviewStatus']) ? $_POST['editInterviewStatus'] : '';
    $recordID = isset($_POST['recordID']) ? $_POST['recordID'] : '';

    $updated = $scdb->query(
        "UPDATE learner_interviews SET
        stageID = '" . $stageID . "',
        interviewDate = '" . $interviewDate . "',
        interviewEmployer = '" . $interviewEmployer . "',
        interviewFeedback = '" . $interviewFeedback . "',
        status = '" . $interviewStatus . "'
        WHERE ID = '" . $recordID  . "';"
    );

    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Interview record edited", 'userID' => $auid]);

    header('Location: view-learner.php');
}

$cus = getCustomer();
$ass = getAssessment($cus['ID']);
$aid = $ass['ID'];

$expectedDocs = unserialize($scdb->get_var("SELECT expectedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';"));
$checkedDocs = unserialize($scdb->get_var("SELECT checkedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';"));
$expDocCount = 0;
if (!$expectedDocs) {
    $autoCheck = true;
    $expDocCount = $scdb->get_var("SELECT COUNT(*) FROM file_types WHERE fileType = '" . $doc . "' AND leadID = '" . $cus['ID'] . "' AND active = 1;");
} else {
    $autoCheck = false;
    foreach ($expectedDocs as $doc) {
        $expDocCount += $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE fileType = '" . $doc . "' AND leadID = '" . $cus['ID'] . "' AND active = 1;") >= 1 ? 1 : 0;
    }
}

$expDocTotalCount = count($expectedDocs);
$checkDocWidth = $checkedDocs != 0 ? floor((count($checkedDocs) / $expDocTotalCount) * 100) : 0;
$expDocWidth = floor(($expDocCount / $expDocTotalCount) * 100) - $checkDocWidth;

$rejectedDocCount = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND checked = 2 AND active = 1;");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->

    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Learner</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>
                                <?php echo $cus['firstName'] . " " . $cus['lastName']; ?>
                            </b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learner View</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <?php
                            if ($aul == 18 || $aul == 17) {
                                if (in_array("details", $displayTabs)) {
                            ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Learner Details</span></a></li>
                                <?php
                                }
                            } else {
                                ?>
                                <!-- <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#overview" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Learner Overview</span></a></li> -->
                                <?php if (in_array("details", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Learner Details</span></a></li>
                                <?php }
                                if (in_array("learning_skills", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#learning_skills" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span>
                                            <span class="hidden-xs-down">Skills Gap</span></a> </li>
                                <?php }
                                if (in_array("inflight", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#inflight" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span>
                                            <span class="hidden-xs-down">Courses</span></a> </li>
                                <?php }
                                if (in_array("learning_plan", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#plan" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Learner Plan</span></a> </li>
                                <?php }

                                if (in_array("destination", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#destination" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Destination Tracking</span></a> </li>
                                <?php }
                                if (in_array("interview", $displayTabs)) { ?>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#interview" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Interview Records</span></a> </li>
                                <?php }
                                if (in_array("emailcontact", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#emailcontact" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span>
                                            <span class="hidden-xs-down">Contact Tools</span></a></li>
                                <?php }
                                if (in_array("notes", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#notes" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Notes</span></a></li>
                                <?php }
                                if (in_array("documents", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#documents" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Documents</span></a></li>
                                <?php }
                                if (in_array("history", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#history" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Learner History</span></a></li>
                                <?php }
                                if (in_array("skills_assessment", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#skills_assessment" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Skills Assessment</span></a></li>
                                <?php }
                                if (in_array("delivery", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#delivery" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Delivery</span></a></li>
                                <?php }
                                if (in_array("refer", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#refer" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Refer A Friend</span></a></li>
                                <?php }
                                if (in_array("reviews", $displayTabs)) { ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#reviews" role="tab"><span class="hidden-sm-up"><i class="fas fa-archive"></i></span> <span class="hidden-xs-down">Reviews</span></a></li>
                            <?php
                                }
                            }
                            ?>
                        </ul>

                        <div class="tab-content">
                            <?php
                            if ($aul == 18 || $aul == 17) {
                            ?>
                                <div class="tab-pane" id="details" role="tabpanel">
                                    <?php include('inc/learner_details.php'); ?>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="tab-pane" id="details" role="tabpanel">
                                    <?php include('inc/learner_details.php'); ?>
                                </div>

                                <div class="tab-pane" id="inflight" role="tabpanel">
                                    <?php include('inc/learner_training.php'); ?>
                                </div>

                                <div class="tab-pane" id="learning_skills" role="tabpanel">
                                    <?php include('inc/learner_skills.php'); ?>
                                </div>

                                <div class="tab-pane" id="plan" role="tabpanel">
                                    <?php include('inc/learner_plan.php'); ?>
                                </div>

                                <div class="tab-pane" id="destination" role="tabpanel">
                                    <?php include('inc/learner_destination.php'); ?>
                                </div>

                                <div class="tab-pane" id="interview" role="tabpanel">
                                    <?php include('inc/learner_interviews.php'); ?>
                                </div>

                                <div class="tab-pane" id="emailcontact" role="tabpanel">
                                    <?php include('inc/learner_contact.php'); ?>
                                </div>

                                <div class="tab-pane" id="notes" role="tabpanel">
                                    <?php include('inc/learner_notes.php'); ?>
                                </div>

                                <div class="tab-pane" id="documents" role="tabpanel">
                                    <?php include('inc/learner_documents.php'); ?>
                                </div>

                                <div class="tab-pane" id="history" role="tabpanel">
                                    <?php include('inc/learner_history.php'); ?>
                                </div>

                                <div class="tab-pane" id="skills_assessment" role="tabpanel">
                                    <?php include('inc/learner_assessment.php'); ?>
                                </div>

                                <div class="tab-pane" id="delivery" role="tabpanel">
                                    <?php include('inc/learner_delivery.php'); ?>
                                </div>

                                <div class="tab-pane" id="refer" role="tabpanel">
                                    <?php include('inc/learner_refer.php'); ?>
                                </div>

                                <div class="tab-pane" id="reviews" role="tabpanel">
                                    <?php include('inc/learner_reviews.php'); ?>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>


    <script>
        $(function() {
            // For select 2
            $(".select2").select2();
            $('.dropify').dropify();

        });


        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
        $(document).ready(function() {
            // Check for setTab parameter in URL
            function getUrlParameter(name) {
                name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
                var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
                var results = regex.exec(location.search);
                return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
            }

            var tabParam = getUrlParameter('setTab');
            if (tabParam) {
                // Set the active tab based on URL parameter
                localStorage.setItem('activeTab', '#' + tabParam);
            }

            // Existing code for tab toggling
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });

            let found = false;
            Array.from(document.getElementById("myTab").getElementsByTagName('li')).forEach((element) => {
                if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                    $('#myTab a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                    found = true;
                }
            });

            if (!found) {
                var activeTab = document.getElementById("myTab").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                if (activeTab) {
                    $('#myTab a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                }
            }
        });
    </script>
</body>

</html>