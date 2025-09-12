<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;

$learnerCourseID = $doc->learnerCourseID;

$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$sourcePath = PATH . '/uploaded_docs/' . $lid . '_ASF_Enrolment_Form_Course' . $learnerCourseID . '.pdf';
$signedPath = PATH . '/uploaded_docs/' . $lid . '_Signed_ASF_Enrolment_Paperwork_Course' . $learnerCourseID . '.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 9, 55, 109, 60, 12);
$texts->addText($learnerDetails->firstName . " " . $learnerDetails->lastName, 9, 54, 132, 114, 10);
$texts->addText(date("jS F Y"), 9, 54, 149, 90, 12);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName = $lid . '_Signed_ASF_Enrolment_Paperwork_Course' . $learnerCourseID . '.pdf';
$check = $scdb->get_var("SELECT ID FROM learner_docs WHERE leadID = '" . $lid . "' AND docName = '" . $fileName . "' AND active = '1';");


$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => 'South Yorkshire ASF Signed Paperwork ' . $courseName,
        'signatureStage' => 2,
        'learnerCourseID' => $learnerCourseID,
        'checked' => 0,
        'fileType' => 84
    ]
);

header('Location: esignCertificate.php?docID=' . $learnerSignedDocID);
