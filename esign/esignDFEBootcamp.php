<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;

$learnerCourseID = $doc->learnerCourseID;
$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$sourcePath = FILEPATH . $doc->docName;
$signedPath = FILEPATH . '/signed_paperwork/' . $lid . '_Signed_DFE_Bootcamp_Paperwork_Course' . $learnerCourseID . '.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 14, 85, 140, 60, 12);
$texts->addText($learnerDetails->firstName . " " . $learnerDetails->lastName, 14, 85, 160, 114, 10);
$texts->addText(date("jS F Y"), 14, 85, 169, 90, 12);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName = '/signed_paperwork/' .  $lid . '_Signed_DFE_Bootcamp_Paperwork_Course' . $learnerCourseID . '.pdf';


$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => 'DFE Bootcamp Signed Paperwork ' . $courseName,
        'learnerCourseID' => $learnerCourseID,
        'signatureStage' => 2,
        'checked' => 0,
        'fileType' => 56
    ]
);


header('Location: esignCertificate.php?docID=' . $learnerSignedDocID);
