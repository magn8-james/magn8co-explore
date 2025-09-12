<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

//Get Information
$timesheet = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $details->docID . "';");
$cid = explode("_", explode("/", $timesheet->filePath)[1])[0];
$lid = $timesheet->learnerID;
$tutor = $scdb->get_row("SELECT tutorID FROM cohort_aims WHERE cohortID = '" . $timesheet->cohortID . "'")->tutorID;
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");
$tutorSignature = $scdb->get_var("SELECT signature FROM accounts WHERE ID = '" . $tutor . "';");
$sourcePath = PATH . "/portal/" . $timesheet->filePath;
$signedPath = PATH . "/portal/timesheets/" . $cid . "_" . $lid . "_signed_timesheet.pdf";

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 1, 115, 83, 78, 8);
$texts->addText(date("jS F Y"), 1, 118, 97, 78, 9);

$signatures->addSignature($tutorSignature, 1, 115, 100, 78, 8);
$texts->addText(date("jS F Y"), 1, 118, 115, 78, 9);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName = "timesheets/" . $cid . "_" . $lid . "_signed_timesheet.pdf";
$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $lid . "' AND docName = '" . $fileName . "' AND active = '1';");

if (!$check) {
    $inserted = $scdb->insert(
        'learner_docs',
        [
            'leadID' => $lid,
            'docName' => $fileName,
            'displayName' => 'Learner Signed Timesheet',
            'signatureStage' => 3,
            'fileType' => 85
        ]
    );
}

header('Location: esignCertificate.php');
