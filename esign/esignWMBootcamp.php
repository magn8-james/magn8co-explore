<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;

$learnerCourseID = $doc->learnerCourseID;

$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$sourcePath = PATH . '/uploaded_docs/' . $lid . '_WM_Bootcamp_Paperwork_Course' . $learnerCourseID . '.pdf';
$signedPath = PATH . '/uploaded_docs/' . $lid . '_Signed_WM_Bootcamp_Paperwork_Course' . $learnerCourseID . '.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 14, 83, 133, 70, 14);
$texts->addText($learnerDetails->firstName . " " . $learnerDetails->lastName, 14, 85, 153, 114, 10);
$texts->addText(date("jS F Y"), 14, 85, 162, 90, 12);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName =  $lid . '_Signed_WM_Bootcamp_Paperwork_Course' . $learnerCourseID . '.pdf';


$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => 'WM Bootcamp Signed Paperwork ' . $courseName,
        'signatureStage' => 2,
        'learnerCourseID' => $learnerCourseID,
        'checked' => 0,
        'fileType' => 57
    ]
);

header('Location: esignCertificate.php?docID=' . $learnerSignedDocID);
