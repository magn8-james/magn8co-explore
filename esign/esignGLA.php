<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;

$learnerCourseID = $doc->learnerCourseID;


$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$sourcePath = PATH . '/uploaded_docs/' . $lid . '_GLA_Paperwork_Course' . $learnerCourseID . '.pdf';
$signedPath = PATH . '/uploaded_docs/' . $lid . '_Signed_GLA_Paperwork_Course' . $learnerCourseID . '.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 10, 55, 109, 60, 12);
$texts->addText($learnerDetails->firstName . " " . $learnerDetails->lastName, 10, 54, 132, 114, 10);
$texts->addText(date("jS F Y"), 10, 54, 149, 90, 12);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName = $lid . '_Signed_GLA_Paperwork_Course' . $learnerCourseID . '.pdf';


$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => 'GLA AEB Signed Paperwork ' . $courseName,
        'signatureStage' => 2,
        'learnerCourseID' => $learnerCourseID,
        'checked' => 0,
        'fileType' => 53
    ]
);

header('Location: esignCertificate.php');

// if (!$doc) 
// {
//     die("No document found for the provided ID");
// }

// if (!$lid) 
// {
//     die("No lead ID found for the provided document ID");
// }

// if (!$signature) 
// {
//     die("No signature found for the provided lead ID");
// }

// if (!file_exists($originalPdf)) 
// {
//     die("The original PDF file does not exist: " . $originalPdf);
// }